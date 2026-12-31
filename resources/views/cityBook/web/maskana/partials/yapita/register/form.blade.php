{{-- ==========================================
     AUTHENTICATION MODES
=========================================== --}}

<div class="yapita-auth-modes">

    <button
        type="button"
        class="yapita-auth-modes__item is-active"
        data-yapita-auth-mode="login"
        aria-pressed="true"
    >
        <i class="bi bi-box-arrow-in-right"
           aria-hidden="true"></i>

        Iniciar sesión

    </button>

    <button
        type="button"
        class="yapita-auth-modes__item"
        data-yapita-auth-mode="register"
        aria-pressed="false"
    >
        <i class="bi bi-person-plus"
           aria-hidden="true"></i>

        Crear cuenta

    </button>

</div>

{{-- ==========================================
     AUTHENTICATION FORM
=========================================== --}}

<form
    id="yapitaRegisterForm"
    class="yapita-register-form"
    data-yapita-auth-form
    novalidate
>

    @csrf

    {{-- ======================================
         EMAIL
    ======================================= --}}

    <div class="yapita-register-form__group">

        <div class="yapita-register-form__field">

            <i class="bi bi-envelope
                      yapita-register-form__icon"
               aria-hidden="true"></i>

            <div class="yapita-register-form__input-wrapper">

                <label
                    for="yapitaRegisterEmail"
                    class="yapita-register-form__label"
                >
                    {{ __('frontend.yapita.register_halloween.form.email_label') }}
                </label>

                <input
                    type="email"
                    id="yapitaRegisterEmail"
                    name="email"
                    class="yapita-register-form__input"

                    placeholder="tucorreo@ejemplo.com"
                    autocomplete="email"
                    maxlength="254"

                    required
                    aria-describedby="yapitaRegisterEmailError"
                >

            </div>

            <i class="bi bi-check-circle-fill
                      yapita-register-form__valid-icon"
               aria-hidden="true"></i>

        </div>

        <span
            id="yapitaRegisterEmailError"
            class="yapita-register-form__error"
            role="status"
            aria-live="polite"
        ></span>

    </div>

    {{-- ======================================
         PASSWORD
    ======================================= --}}

    <div class="yapita-register-form__group">

        <div class="yapita-register-form__field">

            <i class="bi bi-lock
                      yapita-register-form__icon"
               aria-hidden="true"></i>

            <div class="yapita-register-form__input-wrapper">

                <label
                    for="yapitaRegisterPassword"
                    class="yapita-register-form__label"
                >
                    {{ __('frontend.yapita.register_halloween.form.password_label') }}
                </label>

                <input
                    type="password"
                    id="yapitaRegisterPassword"
                    name="password"
                    class="yapita-register-form__input"

                    placeholder="{{ __('frontend.yapita.register_halloween.form.password_placeholder') }}"

                    autocomplete="current-password"
                    maxlength="128"

                    required
                    aria-describedby="yapitaRegisterPasswordError"
                >

            </div>

            <button
                type="button"
                class="yapita-register-form__toggle-password"

                aria-label="{{ __('frontend.yapita.register_halloween.form.show_password') }}"

                aria-pressed="false"
            >

                <i class="bi bi-eye"
                   aria-hidden="true"></i>

            </button>

        </div>

        <span
            id="yapitaRegisterPasswordError"
            class="yapita-register-form__error"
            role="status"
            aria-live="polite"
        ></span>

    </div>

    {{-- ======================================
         ADDITIONAL DYNAMIC FIELDS
    ======================================= --}}

    <div
        id="yapitaRegisterAdditionalFields"
        class="yapita-auth-fields"
        hidden
    ></div>

    {{-- ======================================
         SUBMIT
    ======================================= --}}

    <button
        type="submit"
        id="yapitaRegisterSubmit"
        class="yapita-register-form__submit"
        data-social-loading-target="serverLogin"
        disabled
    >

        <span data-role="submit-label">

            Iniciar sesión

        </span>

        <i class="bi bi-arrow-right"
           aria-hidden="true"></i>

    </button>

    {{-- ======================================
         FEEDBACK
    ======================================= --}}

    <div
        id="yapitaRegisterFeedback"
        class="yapita-register-form__feedback"
        role="status"
        aria-live="polite"
    ></div>

</form>
