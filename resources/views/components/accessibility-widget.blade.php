<style>
    /* Skip to content link (Fase 2: navigasi keyboard) */
    .skip-to-content-link {
        position: absolute;
        top: -100px;
        left: 1rem;
        z-index: 10000;
        background: #D10100;
        color: #fff;
        padding: 0.75rem 1.25rem;
        border-radius: 0.5rem;
        font-weight: 600;
        font-size: 0.875rem;
        text-decoration: none;
        transition: top 0.2s ease;
    }
    .skip-to-content-link:focus {
        top: 1rem;
    }

    /* Focus outline yang jelas untuk navigasi keyboard */
    :focus-visible {
        outline: 3px solid #D10100 !important;
        outline-offset: 2px !important;
    }

    /* Samakan warna Sienna Accessibility Widget dengan warna WargaKu.
       Sienna nge-set --asw-primary langsung di .asw-widget/.asw-menu,
       jadi kita harus override di selector yang sama + !important
       supaya menang, bukan cuma di :root. */
    .asw-widget,
    .asw-menu {
        --asw-primary: #D10100 !important;
    }
</style>