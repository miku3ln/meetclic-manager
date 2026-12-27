<style
    id="yapita-earn-business-aside-css"
    data-module="home"
    data-component="earn-business-aside"
>

    .yapita-earn-business-aside {

        --yapita-mode-color: #6241CC;

        --yapita-mode-soft: #EDE8FD;

    }

    .yapita-earn-business__info {

        display: flex;

        flex-direction: column;

        gap: 8px;

        padding: 14px;

        background: var(--yapita-mode-soft);

        border-radius: var(--yapita-radius-md);

        color: var(--yapita-mode-color);

    }

    .yapita-earn-business__heading {

        display: flex;

        align-items: center;

        gap: 12px;

    }

    .yapita-earn-business__icon {

        display: flex;

        align-items: center;

        justify-content: center;

        flex-shrink: 0;

        width: 44px;

        height: 44px;

        border-radius: 12px;

        background: var(--yapita-color-white);

        font-size: 22px;

    }

    .yapita-earn-business__name {

        margin: 0;

        font-size: 16px;

        font-weight: 700;

    }

    .yapita-earn-business__category {

        font-size: 12px;

    }

    .yapita-earn-business__address {

        display: flex;

        align-items: center;

        gap: 6px;

        font-size: 12px;

    }

    .yapita-earn-business__count {

        display: flex;

        align-items: center;

        gap: 6px;

        font-size: 13px;

        font-weight: 600;

    }

    /* No repetir la información de la empresa
       dentro de cada tarjeta del detalle. */

    #yapita-earn-business-list .yapita-task__business {

        display: none;

    }

</style>
