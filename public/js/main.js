document.addEventListener('DOMContentLoaded', () => {
    const contactForm = document.getElementById('contactForm');
    
    if (contactForm) {
        contactForm.addEventListener('submit', async (e) => {
            e.preventDefault();

            const submitBtn = contactForm.querySelector('button[type="submit"]');
            const originalBtnText = submitBtn.innerText;
            
            submitBtn.innerText = 'Enviando...';
            submitBtn.disabled = true;

            const formData = new FormData(contactForm);

            try {
                // Apuntamos al archivo puente en la misma carpeta public
                const response = await fetch('send_contact.php', {
                    method: 'POST',
                    body: formData
                });

                if (response.ok) {
                    alert('¡Gracias Jayson recibirá tu mensaje pronto!');
                    contactForm.reset();
                } else {
                    throw new Error('Error en el servidor');
                }

            } catch (error) {
                alert('Error al enviar. Intenta de nuevo.');
            } finally {
                submitBtn.innerText = originalBtnText;
                submitBtn.disabled = false;
            }
        });
    }
});