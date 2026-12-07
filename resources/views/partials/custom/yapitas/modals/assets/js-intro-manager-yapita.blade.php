<script>

    /**
     * YAPITA DISCOVERY MODAL
     *
     * Opens the welcome modal and handles
     * the expandable information section.
     */
    function initYapitaDiscoveryModal() {

        const modalElement = document.getElementById(
            'yapita-discovery-modal'
        );

        if (!modalElement) {
            console.log("no hay .")
            return null;
        }

        const modal = bootstrap.Modal.getOrCreateInstance(
            modalElement
        );

        const $modal = $(modalElement);

        // ==========================================
        // HOW IT WORKS
        // ==========================================

        $modal
            .off('click.yapitaDiscovery')
            .on(
                'click.yapitaDiscovery',
                '[data-role="discovery-how-it-works"]',
                function () {

                    const $button = $(this);

                    const $help = $modal.find(
                        '[data-role="discovery-help"]'
                    );

                    const isHidden = $help.prop('hidden');

                    $help.prop('hidden', !isHidden);

                    $button.attr(
                        'aria-expanded',
                        isHidden ? 'true' : 'false'
                    );

                    if (isHidden) {
                        $help[0]?.scrollIntoView({
                            behavior: 'smooth',
                            block: 'nearest'
                        });
                    }
                }
            );

        // ==========================================
        // RESET HELP WHEN CLOSED
        // ==========================================

        $modal
            .off('hidden.bs.modal.yapitaDiscovery')
            .on(
                'hidden.bs.modal.yapitaDiscovery',
                function () {

                    $modal
                        .find('[data-role="discovery-help"]')
                        .prop('hidden', true);

                    $modal
                        .find('[data-role="discovery-how-it-works"]')
                        .attr('aria-expanded', 'false');

                }
            );

        return {
            open() {
                modal.show();
            },

            close() {
                modal.hide();
            }
        };
    }

    // ==========================================
    // INITIALIZE
    // ==========================================

    $(function () {

        window.yapitaDiscoveryModal =
            initYapitaDiscoveryModal();

        // Show welcome modal when appropriate:
       window.yapitaDiscoveryModal?.open();

    });

</script>
