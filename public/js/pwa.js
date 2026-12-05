
if ('serviceWorker' in navigator) {
    window.addEventListener('load', async () => {
        try {
            const registration =
                await navigator.serviceWorker.register('/sw.js');

            console.log(
                'Salesly Service Worker aktif:',
                registration.scope
            );

        } catch (error) {
            console.error(
                'Gagal mengaktifkan PWA:',
                error
            );
        }
    });
}
