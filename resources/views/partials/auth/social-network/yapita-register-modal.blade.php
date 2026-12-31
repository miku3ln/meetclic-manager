<script id="yapita-register-modal">

    const YapitaRegisterModal = (() => {

        // ==========================================
        // SELECTORS
        // ==========================================

        const selectors = {
            modal: '#yapitaRegisterModal',
            form: '#yapitaRegisterForm',
            email: '#yapitaRegisterEmail',
            password: '#yapitaRegisterPassword',
            submit: '#yapitaRegisterSubmit',
            feedback: '#yapitaRegisterFeedback',
            fields: '#yapitaRegisterAdditionalFields',
            mode: '[data-yapita-auth-mode]',
            dynamicField: '[data-yapita-auth-field]',
            passwordToggle: '.yapita-register-form__toggle-password',
            group: '.yapita-register-form__group',
            openTrigger: '.yapita-register__content'
        };

        // ==========================================
        // STATE
        // ==========================================

        const state = {
            mode: 'login',
            fields: [],
            defaultFields: [],
            isSubmitting: false
        };

        // ==========================================
        // AUTHENTICATION MODES
        // ==========================================

        const modes = {

            login: {
                provider: 'serverLogin',
                submitLabel: 'Iniciar sesión',
                submitIcon: 'bi-box-arrow-in-right',
                showFields: false,
                passwordMinLength: 1,
                autocomplete: 'current-password'
            },

            register: {
                provider: 'server',
                submitLabel: 'Crear mi cuenta',
                submitIcon: 'bi-person-plus',
                showFields: true,
                passwordMinLength: 8,
                autocomplete: 'new-password'
            }

        };

        // ==========================================
        // SUPPORTED FIELD TYPES
        // ==========================================

        const supportedTypes = [
            'text',
            'email',
            'tel',
            'number',
            'date',
            'time',
            'datetime-local',
            'boolean',
            'checkbox',
            'select',
            'textarea'
        ];

        function getMode() {
            return modes[state.mode];
        }

        function getProvider() {
            return getMode().provider;
        }

        // ==========================================
        // LOCAL AUTHENTICATION STATE
        // ==========================================

        function isBusy() {

            return state.isSubmitting === true;

        }

        // ==========================================
        // VALIDATE EMAIL
        // ==========================================

        function validateEmail(value) {

            const email = String(value ?? '').trim();

            if (!email) {
                return 'Ingresa tu correo electrónico.';
            }

            if (email.length > 254) {
                return 'El correo electrónico es demasiado largo.';
            }

            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                return 'Ingresa un correo electrónico válido.';
            }

            return '';

        }

        // ==========================================
        // VALIDATE PASSWORD
        // ==========================================

        function validatePassword(value) {

            const password = String(value ?? '');

            const minLength = getMode().passwordMinLength;

            if (!password) {
                return 'Ingresa tu contraseña.';
            }

            if (password.length < minLength) {

                return 'La contraseña debe tener mínimo '
                    + minLength + ' caracteres.';

            }

            if (password.length > 128) {

                return 'La contraseña no puede superar 128 caracteres.';

            }

            return '';

        }

        // ==========================================
        // FIELD VISUAL STATE
        // ==========================================

        function setFieldState(
            $input,
            error = '',
            showError = true
        ) {

            if (!$input.length) {
                return;
            }

            const $group = $input.closest(selectors.group);

            const $container = $group.find(
                '.yapita-register-form__field'
            );

            const $error = $group.find(
                '.yapita-register-form__error'
            );

            // ======================================
            // GET OR CREATE VALIDATION ICON
            // ======================================

            let $icon = $container.find(
                '[data-role="validation-icon"]'
            );

            if (!$icon.length) {

                $icon = $container.find(
                    '.yapita-register-form__valid-icon'
                ).first();

                if ($icon.length) {

                    $icon

                        .removeClass(
                            'yapita-register-form__valid-icon'
                        )

                        .addClass(
                            'yapita-register-form__status-icon'
                        )

                        .attr(
                            'data-role',
                            'validation-icon'
                        );

                }

            }

            if (!$icon.length) {

                $icon = $('<i>', {

                    class:
                        'bi yapita-register-form__status-icon',

                    'data-role': 'validation-icon',

                    'aria-hidden': 'true'

                }).appendTo($container);

            }

            // ======================================
            // VERIFY VALUE
            // ======================================

            const hasValue = $input.is(':checkbox')

                ? $input.is(':checked')

                : String($input.val() ?? '').length > 0;

            const invalid = Boolean(error) && showError;

            const valid = !error && hasValue;

            const status = invalid

                ? 'invalid'

                : valid

                    ? 'valid'

                    : 'neutral';

            // ======================================
            // UPDATE GROUP
            // ======================================

            $group

                .attr('data-yapita-validation', status)

                .toggleClass('is-valid', valid)

                .toggleClass('is-invalid', invalid)

                .toggleClass(
                    'yapita-register-form__group--valid',
                    valid
                )

                .toggleClass(
                    'yapita-register-form__group--invalid',
                    invalid
                );

            $input.attr(
                'aria-invalid',
                String(invalid)
            );

            // ======================================
            // UPDATE ICON
            // ======================================

            $icon

                .removeClass(
                    'bi-check-circle-fill '
                    + 'bi-exclamation-circle-fill '
                    + 'bi-x-circle-fill'
                )

                .prop('hidden', status === 'neutral');

            if (valid) {

                $icon.addClass('bi-check-circle-fill');

            } else if (invalid) {

                $icon.addClass('bi-exclamation-circle-fill');

            }

            $error.text(invalid ? error : '');

        }

        // ==========================================
        // NORMALIZE DYNAMIC FIELDS
        // ==========================================

        function normalizeFields(fields = []) {

            if (!Array.isArray(fields)) {
                throw new Error('Fields debe ser un arreglo.');
            }

            const keys = new Set();

            const reservedKeys = [
                '__proto__',
                'constructor',
                'prototype',
                'email',
                'password',
                'role',
                'is_admin'
            ];

            return fields.map(function (field) {

                const key = String(field.key || '').trim();

                const type = field.type || 'text';

                if (

                    !/^[a-zA-Z][a-zA-Z0-9_]*$/.test(key) ||

                    keys.has(key) ||

                    reservedKeys.includes(key)

                ) {

                    throw new Error(
                        'Campo inválido o duplicado: ' + key
                    );

                }

                if (!supportedTypes.includes(type)) {

                    throw new Error(
                        'Tipo de campo no soportado: ' + type
                    );

                }

                keys.add(key);

                return {

                    ...field,

                    key: key,

                    type: type,

                    title: field.title || key,

                    required: [
                        true,
                        1,
                        '1',
                        'true'
                    ].includes(field.required)

                };

            });

        }

        // ==========================================
        // CREATE DYNAMIC FIELD
        // ==========================================

        function createField(field) {

            const id = 'yapita-register-field-' + field.key;

            const $group = $('<div>', {

                class: 'yapita-register-form__group',

                'data-yapita-field-group': field.key

            });

            const $container = $('<div>', {

                class: 'yapita-register-form__field'

            }).appendTo($group);

            // ======================================
            // FIELD ICON
            // ======================================

            $('<i>', {

                class: 'bi '

                    + (field.icon || 'bi-info-circle')

                    + ' yapita-register-form__icon',

                'aria-hidden': 'true'

            }).appendTo($container);

            // ======================================
            // WRAPPER
            // ======================================

            const $wrapper = $('<div>', {

                class: 'yapita-register-form__input-wrapper'

            }).appendTo($container);

            // ======================================
            // LABEL
            // ======================================

            $('<label>', {

                for: id,

                class: 'yapita-register-form__label',

                text: field.title

                    + (field.required ? ' *' : ' (opcional)')

            }).appendTo($wrapper);

            let $input;

            // ======================================
            // SELECT AND BOOLEAN
            // ======================================

            if (['select', 'boolean'].includes(field.type)) {

                $input = $('<select>', {

                    class: 'yapita-register-form__input'

                });

                $('<option>', {

                    value: '',

                    text: 'Seleccionar'

                }).appendTo($input);

                const options = field.type === 'boolean'

                    ? [

                        { value: '1', label: 'Sí' },

                        { value: '0', label: 'No' }

                    ]

                    : (field.options || []);

                options.forEach(function (option) {

                    $('<option>', {

                        value: String(option.value),

                        text: option.label

                    }).appendTo($input);

                });

            } else if (field.type === 'textarea') {

                // ==================================
                // TEXTAREA
                // ==================================

                $input = $('<textarea>', {

                    class: 'yapita-register-form__input'
                        + ' yapita-auth-fields__textarea',

                    rows: field.rows || 3

                });

            } else if (field.type === 'checkbox') {

                // ==================================
                // CHECKBOX
                // ==================================

                $input = $('<input>', {

                    type: 'checkbox',

                    class: 'form-check-input'
                        + ' yapita-auth-fields__checkbox'

                });

            } else {

                // ==================================
                // GENERIC INPUT
                // ==================================

                $input = $('<input>', {

                    type: field.type,

                    class: 'yapita-register-form__input'

                });

            }

            // ======================================
            // FIELD ATTRIBUTES
            // ======================================

            $input.attr({

                id: id,

                name: 'fields[' + field.key + ']',

                'data-yapita-auth-field': field.key,

                'data-field-type': field.type,

                'aria-required': String(field.required),

                placeholder: field.placeholder || ''

            });

            $input.prop('required', field.required);

            // ======================================
            // CONFIGURABLE VALIDATION RULES
            // ======================================

            const attributes = {

                min: 'min',

                max: 'max',

                step: 'step',

                pattern: 'pattern',

                minLength: 'minlength',

                maxLength: 'maxlength',

                autocomplete: 'autocomplete'

            };

            Object.entries(attributes).forEach(

                function ([property, attribute]) {

                    if (field[property] != null) {

                        $input.attr(
                            attribute,
                            field[property]
                        );

                    }

                }

            );

            // ======================================
            // DEFAULT VALUE
            // ======================================

            const value = field.defaultValue;

            if (field.type === 'checkbox') {

                $input.prop(

                    'checked',

                    [true, 1, '1', 'true'].includes(value)

                );

            } else if (field.type === 'boolean') {

                $input.val(

                    value == null || value === ''

                        ? ''

                        : [true, 1, '1', 'true'].includes(value)

                            ? '1'

                            : '0'

                );

            } else {

                $input.val(value ?? '');

            }

            $wrapper.append($input);

            // ======================================
            // VALIDATION ICON
            // ======================================

            $('<i>', {

                class: 'bi yapita-register-form__status-icon',

                'data-role': 'validation-icon',

                'aria-hidden': 'true',

                hidden: true

            }).appendTo($container);

            // ======================================
            // DESCRIPTION
            // ======================================

            if (field.description) {

                $('<small>', {

                    id: id + '-description',

                    class: 'yapita-auth-fields__description',

                    text: field.description

                }).appendTo($group);

            }

            // ======================================
            // ERROR MESSAGE
            // ======================================

            $('<span>', {

                id: id + '-error',

                class: 'yapita-register-form__error',

                role: 'status',

                'aria-live': 'polite'

            }).appendTo($group);

            $input.attr(

                'aria-describedby',

                (field.description ? id + '-description ' : '')

                + id + '-error'

            );

            return $group;

        }

        // ==========================================
        // RENDER DYNAMIC FIELDS
        // ==========================================

        function renderFields() {

            const $container = $(selectors.fields);

            $container.empty();

            const visible =

                state.mode === 'register' &&

                state.fields.length > 0;

            $container.prop('hidden', !visible);

            if (!visible) {

                return;

            }

            state.fields.forEach(function (field) {

                $container.append(createField(field));

            });

        }

        // ==========================================
        // VALIDATE DYNAMIC FIELD
        // ==========================================

        function validateDynamicField(input, field) {

            if (!input || !field) {

                return 'Campo no configurado correctamente.';

            }

            const $input = $(input);

            const value = String($input.val() ?? '');

            // ======================================
            // CHECKBOX
            // ======================================

            if (field.type === 'checkbox') {

                return field.required && !input.checked

                    ? field.requiredMessage
                    || 'Debes seleccionar esta opción.'

                    : '';

            }

            // ======================================
            // INVALID INPUT
            // ======================================

            if (input.validity.badInput) {

                return 'Ingresa un valor válido.';

            }

            // ======================================
            // REQUIRED
            // ======================================

            if (field.required && value.trim() === '') {

                return field.requiredMessage

                    || 'El campo ' + field.title
                    + ' es obligatorio.';

            }

            // ======================================
            // OPTIONAL EMPTY
            // ======================================

            if (!field.required && value === '') {

                return '';

            }

            // ======================================
            // BOOLEAN
            // ======================================

            if (

                field.type === 'boolean' &&

                !['0', '1'].includes(value)

            ) {

                return 'Selecciona Sí o No.';

            }

            // ======================================
            // SELECT
            // ======================================

            if (field.type === 'select') {

                const exists = (field.options || []).some(

                    option => String(option.value) === value

                );

                if (!exists) {

                    return 'Selecciona una opción válida.';

                }

            }

            // ======================================
            // EMAIL
            // ======================================

            if (field.type === 'email') {

                const error = validateEmail(value);

                if (error) {
                    return error;
                }

            }

            // ======================================
            // TEXT VALIDATION
            // ======================================

            if (

                ['text', 'tel', 'email', 'textarea']

                    .includes(field.type)

            ) {

                if (

                    field.minLength != null &&

                    value.length < Number(field.minLength)

                ) {

                    return field.minLengthMessage

                        || 'Ingresa mínimo '
                        + field.minLength
                        + ' caracteres.';

                }

                if (

                    field.maxLength != null &&

                    value.length > Number(field.maxLength)

                ) {

                    return field.maxLengthMessage

                        || 'Ingresa máximo '
                        + field.maxLength
                        + ' caracteres.';

                }

                if (field.pattern) {

                    try {

                        const regex = new RegExp(

                            '^(?:' + field.pattern + ')$',

                            'u'

                        );

                        if (!regex.test(value)) {

                            return field.patternMessage

                                || 'El formato no es válido.';

                        }

                    } catch (error) {

                        return 'Configuración de campo inválida.';

                    }

                }

            }

            // ======================================
            // NUMBER
            // ======================================

            if (field.type === 'number') {

                const number = Number(value);

                if (!Number.isFinite(number)) {

                    return 'Ingresa un número válido.';

                }

                if (

                    field.min != null &&

                    number < Number(field.min)

                ) {

                    return 'El mínimo permitido es '
                        + field.min + '.';

                }

                if (

                    field.max != null &&

                    number > Number(field.max)

                ) {

                    return 'El máximo permitido es '
                        + field.max + '.';

                }

            }

            // ======================================
            // HTML5 VALIDATION
            // ======================================

            if (!input.validity.valid) {

                return input.validationMessage

                    || 'Revisa este campo.';

            }

            return '';

        }

        // ==========================================
        // CENTRAL FORM VALIDATION
        // ==========================================

        function validateForm(

            showErrors = false,

            updateFieldState = true

        ) {

            const $email = $(selectors.email);

            const $password = $(selectors.password);

            const $submit = $(selectors.submit);

            if (

                !$email.length ||

                !$password.length ||

                isBusy()

            ) {

                $submit.prop('disabled', true);

                return false;

            }

            let isValid = true;

            // ======================================
            // EMAIL
            // ======================================

            const emailError = validateEmail($email.val());

            if (emailError) {

                isValid = false;

            }

            if (updateFieldState) {

                setFieldState(

                    $email,

                    emailError,

                    showErrors || $email.data('touched') === true

                );

            }

            // ======================================
            // PASSWORD
            // ======================================

            const passwordError = validatePassword(

                $password.val()

            );

            if (passwordError) {

                isValid = false;

            }

            if (updateFieldState) {

                setFieldState(

                    $password,

                    passwordError,

                    showErrors || $password.data('touched') === true

                );

            }

            // ======================================
            // REGISTER: VALIDATE ALL DYNAMIC FIELDS
            // ======================================

            if (state.mode === 'register') {

                const $fields = $(selectors.fields)

                    .find(selectors.dynamicField);

                if ($fields.length !== state.fields.length) {

                    isValid = false;

                }

                state.fields.forEach(function (field) {

                    const $input = $fields.filter(function () {

                        return $(this).attr(

                            'data-yapita-auth-field'

                        ) === field.key;

                    });

                    if ($input.length !== 1) {

                        isValid = false;

                        return;

                    }

                    const error = validateDynamicField(

                        $input[0],

                        field

                    );

                    if (error) {

                        isValid = false;

                    }

                    if (updateFieldState) {

                        setFieldState(

                            $input,

                            error,

                            showErrors

                            || $input.data('touched') === true

                        );

                    }

                });

            }

            // ======================================
            // SINGLE SOURCE OF TRUTH FOR SUBMIT
            // ======================================

            $submit.prop(

                'disabled',

                !isValid

            );

            return isValid;

        }

        // ==========================================
        // GET DYNAMIC FIELD VALUES
        // ==========================================

        function getAdditionalValues() {

            const values = {};

            if (state.mode !== 'register') {

                return values;

            }

            $(selectors.fields)

                .find(selectors.dynamicField)

                .each(function () {

                    const $input = $(this);

                    const key = $input.attr(
                        'data-yapita-auth-field'
                    );

                    const type = $input.attr(
                        'data-field-type'
                    );

                    let value = $input.val() ?? '';

                    if (type === 'checkbox') {

                        value = this.checked ? 1 : 0;

                    } else if (

                        ['boolean', 'number'].includes(type)

                    ) {

                        value = value === ''

                            ? ''

                            : Number(value);

                    }

                    values[key] = value;

                });

            return values;

        }

        // ==========================================
        // GET COMPLETE PAYLOAD
        // ==========================================

        function getFormValues() {

            const payload = {

                email: String(

                    $(selectors.email).val() ?? ''

                ).trim(),

                password: String(

                    $(selectors.password).val() ?? ''

                )

            };

            if (state.mode === 'register') {

                payload.fields = getAdditionalValues();

            }

            return payload;

        }

        // ==========================================
        // CLEAR ERRORS
        // ==========================================

        function clearErrors() {

            const $form = $(selectors.form);

            $(selectors.feedback).empty();

            $form.find(

                '.yapita-register-form__error'

            ).empty();

            $form.find(selectors.group)

                .removeClass(

                    'is-valid is-invalid '

                    + 'yapita-register-form__group--valid '

                    + 'yapita-register-form__group--invalid'

                )

                .removeAttr('data-yapita-validation');

            $form.find('input, select, textarea')

                .removeData('touched')

                .removeAttr('aria-invalid');

            $form.find('[data-role="validation-icon"]')

                .prop('hidden', true);

        }

        // ==========================================
        // SHOW SERVER ERRORS
        // ==========================================

        function showError(detail = {}) {

            $(selectors.feedback).text(

                detail.message

                || 'No se pudo completar la autenticación.'

            );

            const errors = detail.errors

                || detail.details

                || {};

            const message = value => Array.isArray(value)

                ? value[0]

                : value;

            if (errors.email) {

                setFieldState(

                    $(selectors.email),

                    message(errors.email),

                    true

                );

            }

            if (errors.password) {

                setFieldState(

                    $(selectors.password),

                    message(errors.password),

                    true

                );

            }

            $(selectors.fields)

                .find(selectors.dynamicField)

                .each(function () {

                    const $input = $(this);

                    const key = $input.attr(
                        'data-yapita-auth-field'
                    );

                    const error = errors['fields.' + key]

                        ?? errors.fields?.[key];

                    if (error) {

                        setFieldState(

                            $input,

                            message(error),

                            true

                        );

                    }

                });

        }

        // ==========================================
        // RESET PASSWORD VISIBILITY
        // ==========================================

        function resetPasswordVisibility() {

            $(selectors.password).attr(

                'type',

                'password'

            );

            $(selectors.passwordToggle)

                .attr({

                    'aria-label': 'Mostrar contraseña',

                    'aria-pressed': 'false'

                })

                .find('i')

                .removeClass('bi-eye-slash')

                .addClass('bi-eye');

        }

        // ==========================================
        // TOGGLE PASSWORD VISIBILITY
        // ==========================================

        function togglePassword() {

            const $password = $(selectors.password);

            const visible = $password.attr('type') === 'text';

            $password.attr(

                'type',

                visible ? 'password' : 'text'

            );

            $(selectors.passwordToggle)

                .attr({

                    'aria-label': visible

                        ? 'Mostrar contraseña'

                        : 'Ocultar contraseña',

                    'aria-pressed': String(!visible)

                })

                .find('i')

                .toggleClass('bi-eye', visible)

                .toggleClass('bi-eye-slash', !visible);

        }

        // ==========================================
        // UPDATE SUBMIT CONTENT
        // ==========================================

        function updateSubmitContent() {

            const mode = getMode();

            const $submit = $(selectors.submit);

            $submit.attr(

                'data-yapita-auth-provider',

                mode.provider

            );

            $submit.find('[data-role="submit-label"]')

                .text(

                    isBusy()

                        ? 'Procesando...'

                        : mode.submitLabel

                );

            $submit.find('i')

                .attr(

                    'class',

                    'bi ' + mode.submitIcon

                );

        }

        // ==========================================
        // LOADING STATE
        // ==========================================

        function syncBusy() {

            const busy = isBusy();

            $(selectors.modal)

                .find(selectors.mode)

                .prop('disabled', busy);

            $(selectors.form)

                .find(
                    'input:not([type="hidden"]), select, textarea'
                )

                .prop('disabled', busy);

            $(selectors.passwordToggle)

                .prop('disabled', busy);

            $(selectors.form)

                .attr('aria-busy', String(busy));

            updateSubmitContent();

            // La misma validación administra el botón
            // al comenzar y finalizar la solicitud.

            validateForm(false, false);

        }

        // ==========================================
        // CHANGE AUTHENTICATION MODE
        // ==========================================

        function setMode(mode) {

            if (

                !Object.prototype.hasOwnProperty.call(modes, mode)

                || isBusy()

            ) {

                return false;

            }

            // ======================================
            // SAVE ACTIVE MODE
            // ======================================

            state.mode = mode;

            const config = getMode();

            $(selectors.form).attr(

                'data-yapita-auth-mode-current',

                mode

            );

            // ======================================
            // UPDATE MODE BUTTONS
            // ======================================

            $(selectors.modal)

                .find(selectors.mode)

                .each(function () {

                    const active =

                        $(this).attr('data-yapita-auth-mode')

                        === state.mode;

                    $(this)

                        .toggleClass('is-active', active)

                        .attr('aria-pressed', String(active));

                });

            // ======================================
            // PASSWORD VALIDATION RULES
            // ======================================

            const $password = $(selectors.password);

            $password.attr(

                'autocomplete',

                config.autocomplete

            );

            if (state.mode === 'register') {

                $password.attr(

                    'minlength',

                    config.passwordMinLength

                );

            } else {

                $password.removeAttr('minlength');

            }

            // ======================================
            // UPDATE FORM
            // ======================================

            resetPasswordVisibility();

            clearErrors();

            renderFields();

            updateSubmitContent();

            validateForm(false);

            return true;

        }

        // ==========================================
        // SUBMIT AUTHENTICATION
        // ==========================================

        async function handleSubmit(event) {

            event.preventDefault();

            // Evitar que el submit llegue a otro
            // listener delegado de autenticación.

            event.stopPropagation();

            if (isBusy()) {

                return;

            }

            clearErrors();

            // ======================================
            // VALIDATE BEFORE SUBMIT
            // ======================================

            if (!validateForm(true)) {

                return;

            }

            // ======================================
            // GET ACTUAL PROVIDER
            // ======================================

            const provider = getProvider();

            const payload = getFormValues();

            // ======================================
            // START REQUEST
            // ======================================

            state.isSubmitting = true;

            syncBusy();

            try {

                const util = window.SocialNetworkLoginUtil;

                if (

                    !util ||

                    typeof util.authenticate !== 'function'

                ) {

                    throw new Error(
                        'Servicio de autenticación no configurado.'
                    );

                }

                // Solo mostrar el proveedor en consola.
                // Nunca imprimir el payload con contraseña.

                console.info(

                    '[Yapita Auth] Provider:',

                    provider

                );

                await util.authenticate(

                    provider,

                    payload

                );

                // El proceso de recompensa se conserva
                // en los eventos de autenticación existentes.

            } catch (error) {

                showError({

                    message:
                        'No se pudo completar la autenticación.'

                });

            } finally {

                state.isSubmitting = false;

                syncBusy();

            }

        }

        // ==========================================
        // GOOGLE BUTTON
        // ==========================================

        async function renderGoogle() {

            try {

                await window.SocialNetworkLoginUtil

                    .renderGoogleButton(

                        '#yapita-google-login',

                        {

                            type: 'standard',

                            theme: 'outline',

                            size: 'large',

                            text: 'continue_with',

                            shape: 'pill',

                            logo_alignment: 'left'

                        }

                    );

            } catch (error) {

                console.warn(

                    '[Yapita Auth] Google no disponible.'

                );

            }

        }

        // ==========================================
        // RESET FORM
        // ==========================================

        function resetForm() {

            $(selectors.form)[0]?.reset();

            $(selectors.password).val('');

            resetPasswordVisibility();

            clearErrors();

            renderFields();

            updateSubmitContent();

            validateForm(false);

        }

        // ==========================================
        // OPEN MODAL
        // ==========================================

        function open(options = {}) {

            if (isBusy()) {

                return false;

            }

            const element = document.querySelector(

                selectors.modal

            );

            if (!element) {

                return false;

            }

            // ======================================
            // CONFIGURE FIELDS
            // ======================================

            state.fields = normalizeFields(

                options.fields ?? state.defaultFields

            );

            // ======================================
            // RESET PREVIOUS VALUES
            // ======================================

            $(selectors.form)[0]?.reset();

            $(selectors.password).val('');

            // ======================================
            // ASSIGN MODE
            // ======================================

            if (!setMode(options.mode || 'login')) {

                return false;

            }

            bootstrap.Modal

                .getOrCreateInstance(element)

                .show();

            return true;

        }

        // ==========================================
        // CLOSE MODAL
        // ==========================================

        function close() {

            const element = document.querySelector(

                selectors.modal

            );

            if (!element) {

                return;

            }

            bootstrap.Modal.getInstance(element)?.hide();

        }

        // ==========================================
        // SET NEW DYNAMIC FIELDS
        // ==========================================

        function setFields(fields = []) {

            if (isBusy()) {

                return false;

            }

            state.fields = normalizeFields(fields);

            renderFields();

            validateForm(false);

            return true;

        }

        // ==========================================
        // BIND EVENTS
        // ==========================================

        function bindEvents() {

            const inputSelector = [

                selectors.email,

                selectors.password,

                selectors.fields

                + ' '

                + selectors.dynamicField

            ].join(', ');

            $(document)

                .off('.yapitaAuthUI')

                // ==================================
                // OPEN REGISTER
                // ==================================

                .on(

                    'click.yapitaAuthUI',

                    selectors.openTrigger,

                    function (event) {

                        event.preventDefault();

                        open({

                            mode: 'register'

                        });

                    }

                )

                // ==================================
                // MODE CHANGE
                // ==================================

                .on(

                    'click.yapitaAuthUI',

                    selectors.modal + ' ' + selectors.mode,

                    function () {

                        const mode = $(this).attr(

                            'data-yapita-auth-mode'

                        );

                        if (mode !== state.mode) {

                            setMode(mode);

                        }

                    }

                )

                // ==================================
                // LIVE VALIDATION
                // ==================================

                .on(

                    'input.yapitaAuthUI '

                    + 'change.yapitaAuthUI '

                    + 'focusout.yapitaAuthUI',

                    inputSelector,

                    function () {

                        if (isBusy()) {

                            return;

                        }

                        $(this).data('touched', true);

                        $(selectors.feedback).empty();

                        validateForm(false);

                    }

                )

                // ==================================
                // PASSWORD VISIBILITY
                // ==================================

                .on(

                    'click.yapitaAuthUI',

                    selectors.modal
                    + ' '
                    + selectors.passwordToggle,

                    togglePassword

                )

                // ==================================
                // MODAL SHOWN
                // ==================================

                .on(

                    'shown.bs.modal.yapitaAuthUI',

                    selectors.modal,

                    function () {

                        validateForm(false);

                        renderGoogle();

                    }

                )

                // ==================================
                // MODAL HIDDEN
                // ==================================

                .on(

                    'hidden.bs.modal.yapitaAuthUI',

                    selectors.modal,

                    function () {

                        if (!isBusy()) {

                            resetForm();

                        } else {

                            $(selectors.password).val('');

                            resetPasswordVisibility();

                        }

                    }

                );

            // ======================================
            // DIRECT SUBMIT EVENT
            // ======================================

            $(selectors.form)

                .off('submit.yapitaAuthUI')

                .on(

                    'submit.yapitaAuthUI',

                    handleSubmit

                );

        }

        // ==========================================
        // INITIALIZATION
        // ==========================================

        function init(config = {}) {

            if (!$(selectors.modal).length) {

                return false;

            }

            state.defaultFields = normalizeFields(

                config.fields || []

            );

            state.fields = state.defaultFields.slice();

            $(selectors.form).attr({

                'data-yapita-auth-form': '',

                novalidate: true

            });

            // El botón de este formulario tendrá
            // su propio administrador de loading.

            $(selectors.submit).removeAttr(

                'data-social-loading-target'

            );

            bindEvents();

            return setMode(config.mode || 'login');

        }

        // ==========================================
        // PUBLIC METHODS
        // ==========================================

        return {

            init,

            open,

            close,

            setMode,

            setFields,

            showError,

            resetForm,

            validateForm,

            getAdditionalValues,

            getFormValues,

            getProvider,

            getMode: function () {

                return state.mode;

            },

            isBusy

        };

    })();

    window.YapitaRegisterModal = YapitaRegisterModal;

</script>
