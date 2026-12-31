<?php

namespace App\Utils;

use App\Models\User;
use App\Models\People;
use App\Models\PeopleGender;
use App\Models\Customer;
use App\Models\CustomerByProfile;
use App\Models\CustomerByInformation;

use App\Models\PeopleNationality;
use App\Models\PeopleProfession;
use App\Models\PeopleTypeIdentification;

use App\Models\InformationPhone;
use App\Models\InformationPhoneOperator;
use App\Models\InformationPhoneType;

use App\Models\RucType;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

use DomainException;
use Throwable;

class UtilUserAdditionalFields
{
    // ==========================================
    // PROCESS STEPS
    // ==========================================

    const STEP_VALIDATION = 'VALIDATION';

    const STEP_USER = 'USER';

    const STEP_PEOPLE = 'PEOPLE';

    const STEP_CUSTOMER = 'CUSTOMER';

    const STEP_CUSTOMER_BY_PROFILE = 'CUSTOMER_BY_PROFILE';

    const STEP_CUSTOMER_BY_INFORMATION = 'CUSTOMER_BY_INFORMATION';

    const STEP_INFORMATION_PHONE = 'INFORMATION_PHONE';

    const STEP_COMPLETED = 'COMPLETED';

    const STEP_NO_FIELDS = 'NO_FIELDS';

    // ==========================================
    // DEFAULT PROFILE VALUES
    // ==========================================

    const DEFAULT_LAST_NAME = 'SIN REGISTRAR';

    const DEFAULT_AGE = 0;

    const CUSTOMER_ENTITY_TYPE = 0;

    // ==========================================
    // ADDITIONAL FIELDS RULES
    // ==========================================

    public static function getRules(): array
    {
        return [

            'phone' => [
                'nullable',
                'string',
                'regex:/^[0-9]{10}$/',
            ],

            'birth_date' => [
                'nullable',
                'date_format:Y-m-d',
                'before_or_equal:today',
            ],

        ];
    }

    // ==========================================
    // VALIDATION MESSAGES
    // ==========================================

    public static function getMessages(): array
    {
        return [

            'phone.string' =>
                'El celular debe ser una cadena de texto.',

            'phone.regex' =>
                'El celular debe contener 10 dígitos.',

            'birth_date.date_format' =>
                'La fecha de nacimiento no tiene un formato válido.',

            'birth_date.before_or_equal' =>
                'La fecha de nacimiento no puede ser futura.',

        ];
    }

    // ==========================================
    // MAIN MANAGER
    // ==========================================

    public function save(
        int $userId,
        array $fields = []
    ): array {

        $step = self::STEP_VALIDATION;

        $errors = [];

        try {

            // ==================================
            // 1. VALIDATE ALLOWED FIELDS
            // ==================================

            $allowedFields = array_keys(
                self::getRules()
            );

            $unknownFields = array_diff(
                array_keys($fields),
                $allowedFields
            );

            if (!empty($unknownFields)) {

                return $this->response(

                    false,

                    'Existen campos adicionales no permitidos.',

                    $step,

                    [
                        'fields' => array_values(
                            $unknownFields
                        )
                    ]

                );

            }

            // ==================================
            // NORMALIZE VALUES
            // ==================================

            $fields = $this->normalizeFields($fields);

            // ==================================
            // VALIDATE VALUES
            // ==================================

            $validator = Validator::make(

                $fields,

                self::getRules(),

                self::getMessages()

            );

            if ($validator->fails()) {

                return $this->response(

                    false,

                    'Los campos adicionales no son válidos.',

                    $step,

                    $validator->errors()->toArray()

                );

            }

            // ==================================
            // REMOVE EMPTY VALUES
            // ==================================

            $fields = array_filter(

                $validator->validated(),

                function ($value) {

                    return $value !== null
                        && $value !== '';

                }

            );

            // ==================================
            // START TRANSACTION
            // ==================================

            $data = DB::transaction(function () use (

                $userId,

                $fields,

                &$step,

                &$errors

            ) {

                // ==============================
                // 2. FIND USER
                // ==============================

                $step = self::STEP_USER;

                $user = User::query()

                    ->where('id', $userId)

                    ->lockForUpdate()

                    ->first();

                if (!$user) {

                    $errors['user_id'] = [
                        'El usuario no existe.'
                    ];

                    throw new DomainException(
                        'No se encontró el usuario.'
                    );

                }

                // ==============================
                // NO ADDITIONAL FIELDS
                // ==============================

                if (empty($fields)) {

                    $step = self::STEP_NO_FIELDS;

                    return [

                        'user_id' => $user->id,

                        'saved_fields' => [],

                    ];

                }

                // ==============================
                // 3. FIND CUSTOMER PROFILE
                // ==============================

                $step = self::STEP_CUSTOMER_BY_PROFILE;

                $profile = CustomerByProfile::query()

                    ->where('user_id', $user->id)

                    ->first();

                $isCreateCustomer = false;

                // ==============================
                // EXISTING PROFILE
                // ==============================

                if ($profile) {

                    // ==========================
                    // FIND CUSTOMER
                    // ==========================

                    $step = self::STEP_CUSTOMER;

                    $customer = Customer::query()

                        ->where(
                            'id',
                            $profile->customer_id
                        )

                        ->lockForUpdate()

                        ->first();

                    if (!$customer) {

                        $errors['customer'] = [

                            'El cliente asociado no existe.'

                        ];

                        throw new DomainException(
                            'No se encontró el cliente.'
                        );

                    }

                    // ==========================
                    // FIND PEOPLE
                    // ==========================

                    $step = self::STEP_PEOPLE;

                    $people = People::query()

                        ->where(
                            'id',
                            $customer->people_id
                        )

                        ->lockForUpdate()

                        ->first();

                    if (!$people) {

                        $errors['people'] = [

                            'La persona asociada no existe.'

                        ];

                        throw new DomainException(
                            'No se encontró la persona.'
                        );

                    }

                } else {

                    // ==========================
                    // CREATE PEOPLE
                    // ==========================

                    $step = self::STEP_PEOPLE;

                    $people = $this->createPeople(

                        $user,

                        $fields,

                        $errors

                    );

                    // ==========================
                    // CREATE CUSTOMER
                    // ==========================

                    $step = self::STEP_CUSTOMER;

                    $customer = $this->createCustomer(

                        $people,

                        $errors

                    );

                    // ==========================
                    // CREATE CUSTOMER PROFILE
                    // ==========================

                    $step = self::STEP_CUSTOMER_BY_PROFILE;

                    $profile = $this->createProfile(

                        $user,

                        $customer,

                        $errors

                    );

                    $isCreateCustomer = true;

                }

                // ==============================
                // 4. CUSTOMER INFORMATION
                // ==============================

                $step = self::STEP_CUSTOMER_BY_INFORMATION;

                $information =
                    $this->ensureCustomerInformation(

                        $customer,

                        $errors

                    );

                $savedFields = [];

                // ==============================
                // 5. BIRTH DATE
                // ==============================

                if (array_key_exists('birth_date', $fields)) {

                    $step = self::STEP_PEOPLE;

                    if (!$isCreateCustomer) {

                        $people = $this->saveBirthDate(

                            $people,

                            $fields['birth_date'],

                            $errors

                        );

                    }

                    $savedFields[] = 'birth_date';

                }

                // ==============================
                // 6. PHONE
                // ==============================

                $phone = null;

                if (array_key_exists('phone', $fields)) {

                    $step = self::STEP_INFORMATION_PHONE;

                    $phone = $this->savePhone(

                        $customer,

                        $fields['phone'],

                        $errors

                    );

                    $savedFields[] = 'phone';

                }

                // ==============================
                // 7. COMPLETED
                // ==============================

                $step = self::STEP_COMPLETED;

                return [

                    'user_id' =>
                        $user->id,

                    'people_id' =>
                        $people->id,

                    'customer_id' =>
                        $customer->id,

                    'customer_by_profile_id' =>
                        $profile->id,

                    'customer_by_information_id' =>
                        $information->id,

                    'information_phone_id' =>
                        $phone ? $phone->id : null,

                    'is_create_customer' =>
                        $isCreateCustomer,

                    'saved_fields' =>
                        $savedFields,

                ];

            });

            // ==================================
            // SUCCESS RESPONSE
            // ==================================

            return $this->response(

                true,

                $step === self::STEP_NO_FIELDS

                    ? 'No existen campos adicionales para guardar.'

                    : 'Información adicional guardada correctamente.',

                $step,

                [],

                $data

            );

        } catch (DomainException $exception) {

            // ==================================
            // DOMAIN ERRORS
            // ==================================

            return $this->response(

                false,

                $exception->getMessage(),

                $step,

                $errors

            );

        } catch (Throwable $exception) {

            // ==================================
            // INTERNAL ERRORS
            // ==================================

            report($exception);

            return $this->response(

                false,

                'No se pudo guardar la información adicional.',

                $step,

                !empty($errors)

                    ? $errors

                    : [

                    'internal' => [

                        'Ocurrió un error interno.'

                    ]

                ]

            );

        }

    }

    // ==========================================
    // NORMALIZE FIELDS
    // ==========================================

    private function normalizeFields(
        array $fields
    ): array {

        foreach ($fields as $key => $value) {

            if (is_string($value)) {

                $fields[$key] = trim($value);

            }

            if ($fields[$key] === '') {

                $fields[$key] = null;

            }

        }

        return $fields;

    }

    // ==========================================
    // CREATE PEOPLE
    // ==========================================

    private function createPeople(

        User $user,

        array $fields,

        array &$errors

    ): People {

        // ======================================
        // PREPARE NAME
        // ======================================

        $name = trim((string) $user->name);

        if ($name === '') {

            $name = explode('@', $user->email)[0];

        }

        // ======================================
        // GET DEFAULT GENDER
        // ======================================

        $genderId = PeopleGender::getNotSpecifiedId();

        if ($genderId === null) {

            $errors['gender'] = [

                'No existe el género No especificado.'

            ];

            throw new DomainException(
                'No se encontró el género predeterminado.'
            );

        }

        // ======================================
        // PREPARE ATTRIBUTES
        // ======================================

        $attributes = [

            'name' => Str::limit(

                $name,

                100,

                ''

            ),

            'last_name' =>
                self::DEFAULT_LAST_NAME,

            'birthdate' =>
                $fields['birth_date'] ?? null,

            'age' =>
                self::DEFAULT_AGE,

            'gender' =>
                $genderId,

        ];

        // ======================================
        // VALIDATE PEOPLE
        // ======================================

        $validation = People::validateModel(
            $attributes
        );

        $this->validateResult(

            $validation,

            $errors,

            'No se pudo validar la información de la persona.'

        );

        // ======================================
        // CREATE AND SAVE PEOPLE
        // ======================================

        $model = new People();

        $model->fill($attributes);

        $this->persist(

            $model,

            $errors,

            'No se pudo guardar People.'

        );

        return $model;

    }

    // ==========================================
    // CREATE CUSTOMER
    // ==========================================

    private function createCustomer(

        People $people,

        array &$errors

    ): Customer {

        // ======================================
        // PREPARE CUSTOMER
        // ======================================

        $attributes = [

            'identification_document' =>
                uniqid(),

            'people_type_identification_id' =>
                PeopleTypeIdentification::TYPE_OTHERS_ID,

            'people_id' =>
                $people->id,

            'business_name' =>
                '',

            'business_reason' =>
                '',

            'ruc_type_id' =>
                RucType::RUC_TYPE_ANY,

        ];

        // ======================================
        // VALIDATE CUSTOMER
        // ======================================

        $validation = Customer::validateModel(
            $attributes
        );

        $this->validateResult(

            $validation,

            $errors,

            'No se pudo validar el cliente.'

        );

        // ======================================
        // CREATE AND SAVE CUSTOMER
        // ======================================

        $model = new Customer();

        $model->fill($attributes);

        $this->persist(

            $model,

            $errors,

            'No se pudo guardar Customer.'

        );

        return $model;

    }

    // ==========================================
    // CREATE CUSTOMER BY PROFILE
    // ==========================================

    private function createProfile(

        User $user,

        Customer $customer,

        array &$errors

    ): CustomerByProfile {

        $attributes = [

            'user_id' =>
                $user->id,

            'customer_id' =>
                $customer->id,

        ];

        // ======================================
        // VALIDATE PROFILE
        // ======================================

        $validation = CustomerByProfile::validateModel(
            $attributes
        );

        $this->validateResult(

            $validation,

            $errors,

            'No se pudo validar el perfil del cliente.'

        );

        // ======================================
        // CREATE AND SAVE PROFILE
        // ======================================

        $model = new CustomerByProfile();

        $model->fill($attributes);

        $this->persist(

            $model,

            $errors,

            'No se pudo guardar CustomerByProfile.'

        );

        return $model;

    }

    // ==========================================
    // ENSURE CUSTOMER BY INFORMATION
    // ==========================================

    private function ensureCustomerInformation(

        Customer $customer,

        array &$errors

    ): CustomerByInformation {

        // ======================================
        // VERIFY EXISTING INFORMATION
        // ======================================

        $model = CustomerByInformation::query()

            ->where(
                'customer_id',
                $customer->id
            )

            ->first();

        if ($model) {

            return $model;

        }

        // ======================================
        // PREPARE DEFAULT INFORMATION
        // ======================================

        $attributes = [

            'customer_id' =>
                $customer->id,

            'people_nationality_id' =>
                PeopleNationality::TYPE_ANYONE,

            'people_profession_id' =>
                PeopleProfession::TYPE_ANYONE,

        ];

        // ======================================
        // VALIDATE INFORMATION
        // ======================================

        $validation =
            CustomerByInformation::validateModel(
                $attributes
            );

        $this->validateResult(

            $validation,

            $errors,

            'No se pudo validar la información del cliente.'

        );

        // ======================================
        // CREATE AND SAVE INFORMATION
        // ======================================

        $model = new CustomerByInformation();

        $model->fill($attributes);

        $this->persist(

            $model,

            $errors,

            'No se pudo guardar CustomerByInformation.'

        );

        return $model;

    }

    // ==========================================
    // SAVE BIRTH DATE
    // ==========================================

    private function saveBirthDate(

        People $people,

        string $birthDate,

        array &$errors

    ): People {

        $people->birthdate = $birthDate;

        $this->persist(

            $people,

            $errors,

            'No se pudo actualizar la fecha de nacimiento.'

        );

        return $people;

    }

    // ==========================================
    // SAVE INFORMATION PHONE
    // ==========================================

    private function savePhone(

        Customer $customer,

        string $phone,

        array &$errors

    ): InformationPhone {

        // ======================================
        // 1. PREVENT DUPLICATED PHONE
        // ======================================

        $model = InformationPhone::query()

            ->where(
                'entity_id',
                $customer->id
            )

            ->where(
                'entity_type',
                self::CUSTOMER_ENTITY_TYPE
            )

            ->where(
                'value',
                $phone
            )

            ->first();

        if ($model) {

            // ==================================
            // REACTIVATE EXISTING PHONE
            // ==================================

            if ($model->state !== 'ACTIVE') {

                $model->state = 'ACTIVE';

                $this->persist(

                    $model,

                    $errors,

                    'No se pudo reactivar el celular.'

                );

            }

            return $model;

        }

        // ======================================
        // 2. FIND EXISTING PERSONAL MAIN PHONE
        // ======================================

        $model = InformationPhone::query()

            ->where(
                'entity_id',
                $customer->id
            )

            ->where(
                'entity_type',
                self::CUSTOMER_ENTITY_TYPE
            )

            ->where(
                'main',
                1
            )

            ->where(

                'information_phone_type_id',

                InformationPhoneType::TYPE_PERSONAL_PHONE_ID

            )

            ->first();

        if (!$model) {

            $model = new InformationPhone();

        }

        // ======================================
        // 3. PREPARE PHONE ATTRIBUTES
        // ======================================

        $attributes = [

            'value' =>
                $phone,

            'entity_id' =>
                $customer->id,

            'entity_type' =>
                self::CUSTOMER_ENTITY_TYPE,

            'main' =>
                1,

            'information_phone_operator_id' =>
                $model->information_phone_operator_id
                ?? InformationPhoneOperator::OPERATOR_NOT_SPECIFIC_ID,

            'information_phone_type_id' =>
                InformationPhoneType::TYPE_PERSONAL_PHONE_ID,

            'state' =>
                'ACTIVE',

        ];

        // ======================================
        // 4. VALIDATE INFORMATION PHONE
        // ======================================

        $validation = InformationPhone::validateModel([

            'inputs' =>
                $attributes,

            'rules' =>
                InformationPhone::getRulesModel(),

        ]);

        $this->validateResult(

            $validation,

            $errors,

            'No se pudo validar el celular.'

        );

        // ======================================
        // 5. SAVE INFORMATION PHONE
        // ======================================

        $model->fill($attributes);

        $this->persist(

            $model,

            $errors,

            'No se pudo guardar InformationPhone.'

        );

        return $model;

    }

    // ==========================================
    // VALIDATE MODEL RESULT
    // ==========================================

    private function validateResult(

        array $result,

        array &$errors,

        string $message

    ): void {

        if (!($result['success'] ?? false)) {

            $errors = $result['errors'] ?? [];

            throw new DomainException(
                $message
            );

        }

    }

    // ==========================================
    // PERSIST MODEL
    // ==========================================

    private function persist(

        $model,

        array &$errors,

        string $message

    ): void {

        if (!$model->save()) {

            $errors['model'] = [

                $message

            ];

            throw new DomainException(
                $message
            );

        }

    }

    // ==========================================
    // STANDARD RESPONSE
    // ==========================================

    private function response(

        bool $success,

        string $message,

        string $step,

        array $errors = [],

        array $data = []

    ): array {

        return [

            'success' => $success,

            'message' => $message,

            'step' => $step,

            'errors' => $errors,

            'data' => $data,

        ];

    }

}
