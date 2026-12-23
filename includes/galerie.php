<?php // Agrandissement des images des fiches projet (PhotoSwipe) : liens de #gallery et #gallery1 ?>
<link rel="stylesheet" href="https://unpkg.com/photoswipe@5/dist/photoswipe.css">
<script type="module">
    import PhotoSwipeLightbox from 'https://unpkg.com/photoswipe@5/dist/photoswipe-lightbox.esm.min.js';

    const galerie = new PhotoSwipeLightbox({
        gallery: '#gallery, #gallery1',
        children: 'a',
        pswpModule: () => import('https://unpkg.com/photoswipe@5/dist/photoswipe.esm.min.js')
    });
    galerie.init();
    window.vieDePage?.signal.addEventListener('abort', () => galerie.destroy());
</script>
