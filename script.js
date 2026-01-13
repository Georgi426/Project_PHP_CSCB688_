


document.addEventListener('DOMContentLoaded', function () {
    const realFileBtn = document.getElementById('real-file');
    const fileChosenSpan = document.getElementById('file-chosen');

    if (realFileBtn) {
        realFileBtn.addEventListener('change', function () {
            if (this.files && this.files.length > 0) {
                fileChosenSpan.textContent = this.files[0].name;
            } else {
                fileChosenSpan.textContent = "Няма избран файл";
            }
        });
    }



    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxDetails = document.getElementById('lightbox-details');

    const images = document.querySelectorAll('.img-box img');
    const closeBtn = document.querySelector('.lightbox-close');
    const prevBtn = document.getElementById('lb-prev');
    const nextBtn = document.getElementById('lb-next');

    let currentIndex = 0;
    const imageList = [];
    const exifList = [];


    images.forEach((img, index) => {
        imageList.push(img.src);
        exifList.push(img.getAttribute('data-exif') || "");
        img.style.cursor = 'pointer';

        img.addEventListener('click', () => {
            openLightbox(index);
        });
    });

    function updateLightboxContent(index) {
        lightboxImg.src = imageList[index];
        const exifData = exifList[index];
        lightboxDetails.textContent = exifData ? exifData : "";
        lightboxDetails.style.display = exifData ? "block" : "none";
    }


    function openLightbox(index) {
        currentIndex = index;
        updateLightboxContent(currentIndex);
        lightbox.classList.add('active');
    }


    function closeLightbox() {
        if (!lightbox) return;
        lightbox.classList.remove('active');
        lightboxImg.src = '';
    }


    function nextImage() {
        if (imageList.length === 0) return;
        currentIndex = (currentIndex + 1) % imageList.length;
        updateLightboxContent(currentIndex);
    }

    function prevImage() {
        if (imageList.length === 0) return;
        currentIndex = (currentIndex - 1 + imageList.length) % imageList.length;
        updateLightboxContent(currentIndex);
    }


    if (closeBtn) closeBtn.addEventListener('click', closeLightbox);

    if (lightbox) {
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });
    }

    if (nextBtn) nextBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        nextImage();
    });

    if (prevBtn) prevBtn.addEventListener('click', (e) => {
        e.stopPropagation();
        prevImage();
    });


    document.addEventListener('keydown', (e) => {
        if (!lightbox || !lightbox.classList.contains('active')) return;
        if (e.key === 'Escape') closeLightbox();
        if (e.key === 'ArrowRight') nextImage();
        if (e.key === 'ArrowLeft') prevImage();
    });
});


function toggleLike(imageId, btn) {
    const formData = new FormData();
    formData.append('action', 'toggle_like');
    formData.append('image_id', imageId);


    fetch('index.php', {
        method: 'POST',
        body: formData
    })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                const icon = btn.querySelector('i');
                const countSpan = btn.querySelector('.like-count');


                if (data.liked) {
                    icon.classList.remove('far');
                    icon.classList.add('fas');
                    btn.classList.add('liked');
                } else {
                    icon.classList.remove('fas');
                    icon.classList.add('far');
                    btn.classList.remove('liked');
                }


                countSpan.textContent = data.new_count;
            }
        })
        .catch(error => console.error('Error:', error));
}
