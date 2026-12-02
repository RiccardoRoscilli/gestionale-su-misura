@php
    $gaId = config('services.tracking.ga_measurement_id');
    $pixelId = config('services.tracking.meta_pixel_id');
    $openaiPixelId = config('services.tracking.openai_pixel_id');
    $adsId = config('services.tracking.google_ads_id');
    $adsLeadLabel = config('services.tracking.google_ads_lead_label');
    $adsContactLabel = config('services.tracking.google_ads_contact_label');
@endphp
<script>
    window.trackingConfig = {
        gaId: @json($gaId), adsId: @json($adsId), adsLeadLabel: @json($adsLeadLabel), adsContactLabel: @json($adsContactLabel),
        pixelId: @json($pixelId), openaiPixelId: @json($openaiPixelId), debug: @json(! app()->isProduction())
    };

    // Google (Analytics e Ads) in modalità di consenso v2: il tag parte sempre, ma finché il
    // visitatore non accetta i cookie non ne scrive nessuno e manda a Google solo segnali anonimi,
    // con cui Google stima le conversioni. Meta e OpenAI invece partono solo dopo il consenso.
    (function () {
        var cfg = window.trackingConfig;
        window.dataLayer = window.dataLayer || [];
        window.gtag = function () { dataLayer.push(arguments); };
        var granted = localStorage.getItem('cookieConsent') === 'accepted';
        gtag('consent', 'default', {
            ad_storage: granted ? 'granted' : 'denied',
            ad_user_data: granted ? 'granted' : 'denied',
            ad_personalization: granted ? 'granted' : 'denied',
            analytics_storage: granted ? 'granted' : 'denied',
            wait_for_update: 500
        });
        gtag('set', 'ads_data_redaction', true);
        gtag('set', 'url_passthrough', true);

        var tagId = cfg.gaId || cfg.adsId;
        if (!tagId) return;
        var g = document.createElement('script');
        g.async = true;
        g.src = 'https://www.googletagmanager.com/gtag/js?id=' + encodeURIComponent(tagId);
        document.head.appendChild(g);
        gtag('js', new Date());
        if (cfg.gaId) gtag('config', cfg.gaId);
        if (cfg.adsId) gtag('config', cfg.adsId);
    })();

    // Chiamata dal banner quando il visitatore accetta (e a ogni pagina se aveva già accettato)
    window.loadTracking = function () {
        if (window.trackingLoaded) return;
        window.trackingLoaded = true;
        var cfg = window.trackingConfig;

        gtag('consent', 'update', {
            ad_storage: 'granted', ad_user_data: 'granted', ad_personalization: 'granted', analytics_storage: 'granted'
        });

        // Meta Pixel
        if (cfg.pixelId) {
            !function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?
            n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;
            n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;
            t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,
            document,'script','https://connect.facebook.net/en_US/fbevents.js');
            fbq('init', cfg.pixelId);
            fbq('track', 'PageView');
        }

        // Pixel di ChatGPT Ads (OpenAI), codice base fornito da OpenAI Ads Manager
        if (cfg.openaiPixelId) {
            !function(w,d,s,u){if(w.oaiq)return;var q=function(){q.q.push(arguments)};q.q=[];w.oaiq=q;var j=d.createElement(s);j.async=1;j.src=u;var f=d.getElementsByTagName(s)[0];f.parentNode.insertBefore(j,f)}(window,document,"script","https://bzrcdn.openai.com/sdk/oaiq.min.js");
            oaiq('init', { pixelId: cfg.openaiPixelId, debug: cfg.debug });
        }
    };

    // Evento di conversione: richiesta demo inviata con successo
    window.trackLead = function () {
        var cfg = window.trackingConfig;
        gtag('event', 'generate_lead', { event_category: 'lead_generation', event_label: 'demo_request' });
        if (cfg.adsId && cfg.adsLeadLabel) {
            gtag('event', 'conversion', { send_to: cfg.adsId + '/' + cfg.adsLeadLabel });
        }
        if (typeof window.fbq === 'function') {
            fbq('track', 'Lead');
        }
        if (typeof window.oaiq === 'function') {
            oaiq('measure', 'lead_created', { type: 'customer_action' });
        }
    };

    // Clic su WhatsApp, telefono ed email: contatti che non passano dal modulo
    document.addEventListener('click', function (e) {
        var link = e.target.closest && e.target.closest('a[href]');
        if (!link) return;
        var href = link.getAttribute('href') || '';
        var method = /^https:\/\/(wa\.me|api\.whatsapp\.com)\//.test(href) ? 'whatsapp'
            : href.indexOf('tel:') === 0 ? 'phone'
            : href.indexOf('mailto:') === 0 ? 'email' : null;
        if (!method) return;
        var cfg = window.trackingConfig;
        gtag('event', 'contact_click', { method: method, page_path: location.pathname });
        if (cfg.adsId && cfg.adsContactLabel && method !== 'email') {
            gtag('event', 'conversion', { send_to: cfg.adsId + '/' + cfg.adsContactLabel });
        }
        if (typeof window.fbq === 'function') {
            fbq('track', 'Contact', { method: method });
        }
    });

    // Click sulle demo
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-demo-type]').forEach(function (link) {
            link.addEventListener('click', function () {
                var demoType = this.getAttribute('data-demo-type');
                if (typeof window.gtag === 'function') {
                    gtag('event', 'demo_click', { demo_type: demoType, event_category: 'engagement' });
                }
                if (typeof window.fbq === 'function') {
                    fbq('trackCustom', 'DemoClick', { demo_type: demoType });
                }
            });
        });
    });

    if (localStorage.getItem('cookieConsent') === 'accepted') {
        window.loadTracking();
    }
</script>
