(() => {
    'use strict';

    const installButton = document.getElementById(
        'stv-install-button'
    );

    const iosHelp = document.getElementById(
        'stv-ios-install-help'
    );

    const standaloneMedia = window.matchMedia(
        '(display-mode: standalone)'
    );

    const isStandalone = () => {
        return standaloneMedia.matches
            || window.navigator.standalone === true;
    };

    let installPrompt = null;

    window.addEventListener('beforeinstallprompt', (event) => {
        if (!installButton || isStandalone()) {
            return;
        }

        event.preventDefault();
        installPrompt = event;
        installButton.hidden = false;
    });

    if (installButton) {
        installButton.addEventListener('click', async () => {
            if (!installPrompt) {
                return;
            }

            const prompt = installPrompt;
            installPrompt = null;
            installButton.disabled = true;

            try {
                await prompt.prompt();
                await prompt.userChoice;
            } catch (error) {
                console.warn('Installation prompt unavailable.', error);
            } finally {
                installButton.hidden = true;
                installButton.disabled = false;
            }
        });
    }

    const hideInstallControls = () => {
        installPrompt = null;

        if (installButton) {
            installButton.hidden = true;
        }

        if (iosHelp) {
            iosHelp.hidden = true;
        }
    };

    window.addEventListener('appinstalled', hideInstallControls);

    standaloneMedia.addEventListener('change', () => {
        if (isStandalone()) {
            hideInstallControls();
        }
    });

    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent)
        || (
            navigator.platform === 'MacIntel'
            && navigator.maxTouchPoints > 1
        );

    if (iosHelp && isIOS && !isStandalone()) {
        iosHelp.hidden = false;
    }

    // Remove the shared link from the address bar after the
    // server has populated the form. Leave other parameters intact.
    const currentUrl = new URL(window.location.href);

    if (currentUrl.searchParams.has('shared_url')) {
        currentUrl.searchParams.delete('shared_url');

        window.history.replaceState(
            window.history.state,
            '',
            currentUrl.pathname
                + currentUrl.search
                + currentUrl.hash
        );
    }

    if ('serviceWorker' in navigator && window.isSecureContext) {
        window.addEventListener('load', () => {
            navigator.serviceWorker.register('/sw.js', {
                scope: '/',
                updateViaCache: 'none'
            }).catch((error) => {
                console.warn('Service worker registration failed.', error);
            });
        });
    }
})();