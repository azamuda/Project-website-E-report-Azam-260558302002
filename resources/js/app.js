import { createReportApp } from './ereport-app';

window.reportApp = createReportApp;

document.addEventListener('alpine:init', () => {
    if (window.Alpine) {
        window.Alpine.data('reportApp', createReportApp);
    }
});
