<section id="disqus_thread" class="comentarios comentarios-noticia" name="comentarios">
    <div class="voc-comments-title collapsed" aria-expanded="false">
        <span data-voc-comments-count="<?php echo $post->ID." ".$post->guid ?>"
            data-voc-comments-count-zero-text="Deja tu comentario"
            data-voc-comments-count-show-zero="false"
            data-voc-comments-count-with-literal="true"
            data-voc-comments-count-action="abc:comments:count">
            Comentarios
        </span>
        <span class="icono ver-comentarios">
            <svg viewbox="0 0 24 24">
                <path d="M19,13H13V19H11V13H5V11H11V5H13V11H19V13Z"></path>
            </svg>
        </span>
    </div>
    <div id="comments-container" data-voc-comments
        data-voc-comments-stream-id="<?php echo $post->ID." ".$post->guid?>"
        data-voc-comments-section="blogsabc"
        data-voc-comments-template-name="abc2017"
        data-voc-comments-template="vocento.config.nibara.comments.abc2017"
        data-voc-comments-view-ondemand
        data-voc-comments-enabled-shared-providers="facebook"></div>
</section>

