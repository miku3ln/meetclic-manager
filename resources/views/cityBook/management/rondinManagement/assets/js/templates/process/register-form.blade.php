<script type="text/x-template" id="register-form-template">
    <div>
        <b-form id="LodgingForm" v-on:submit.prevent="_submitForm">
            <h1 class="title-main">
                <span v-form-text="{key:'actions.register','addTitle':''}"
                      v-if="!$v.model.attributes.id.$model"></span>
                <span v-form-text="'actions.update'" v-if="$v.model.attributes.id.$model"></span>

            </h1>

            <b-container>
                <input v-model="model.attributes.id" type="hidden"
                       v-bind:id="getNameAttribute('id')"
                       v-bind:name="getNameAttribute('id')">
                @include('partials.custom.rondin-manager.html-manager')

            </b-container>


            <!-- ✅ Acciones fijas (abajo derecha) -->
            <div class="embark-actions" role="group" aria-label="Acciones de embarque">

                <button type="button"
                        class="btn btn-success btn--manager-process"
                        :disabled="!validateForm()"
                        v-on:click="_saveModel()"

                >
                    <i class="fa fa-floppy-o embark-actions__icon" aria-hidden="true"></i>
                    <span class="embark-actions__text" v-form-text="'actions.register'"></span>
                </button>
                <button type="button"
                        class="embark-actions__btn btn btn-warning btn--manager-process"

                        v-on:click="onReturnMain()"

                >
                    <i class="fa fa-arrow-left embark-actions__icon" aria-hidden="true"></i>
                    <span class="embark-actions__text" v-form-text="'actions.back'"></span>
                </button>
            </div>

        </b-form>

    </div>

</script>

