<script src="https://accounts.google.com/gsi/client"
        async defer></script>
<script id="social-network-config">
    // ==========================================
    // YAPITA - SOCIAL NETWORK CONFIGURATION
    // ==========================================

    window.SocialNetworkConfig = {
        google: {
            enabled: true,
            clientId: @json(config('services.google_modal_register.client_id')),
            endpoint: @json(url('/auth/google/modal'))
        },

        facebook: {
            enabled: false,
            appId: null,
            apiVersion: null,
            endpoint: null
        },

        server: {
            enabled: true,
            endpoint: @json(url('/auth/server/modal'))
        },
        serverLogin: {

            enabled: true,

            endpoint: @json(url('/auth/server/login-modal'))

        }
    };

</script>
