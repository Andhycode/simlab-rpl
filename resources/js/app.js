setTimeout(() => {
    const alert = document.getElementById("success-alert");

    if (alert) {
        alert.style.transition = "opacity 0.5s ease";
        alert.style.opacity = "0";

        setTimeout(() => alert.remove(), 500);
    }
}, 3000);

document.addEventListener('DOMContentLoaded', () => {
    document
        .querySelectorAll('textarea[name="spesifikasi"]')
        .forEach(textarea => {
            const resizeTextarea = () => {
                textarea.style.height = 'auto';
                textarea.style.height = `${textarea.scrollHeight}px`;
            };

            resizeTextarea();

            textarea.addEventListener('input', resizeTextarea);
        });
});
