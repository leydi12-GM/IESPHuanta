<section class="page-section">
    <div class="container">
        <div class="presentacion-grid">
            <div class="presentacion-text">
                <div class="ct-heading">
                    <div class="item-sub-title"><span>IESTP "Huanta"</span></div>
                    <h2 class="item-title">Breve Presentación de la Institución</h2>
                </div>
                <p>El Instituto de Educación Superior Público “Huanta”, fue creado por RM Nro.265-86-ED, del 05 de junio de 1986. Inicialmente, fue creado con las especialidades de Agropecuaria y Electricidad, con RM Nro.265-86; al año siguiente se creó la especialidad de Enfermería Técnica, con RD Nro.3983-87-ED. Posteriormente, las necesidades formativas de la educación técnica, así como la demanda en el mercado laboral de la zona permitieron la sustitución y ampliación de nuevos programas de estudios.</p>

                <p>En la actualidad se ofrecen 5 programas de estudios:</p>
                <ul class="styled-check-list">
                    <?php foreach ($programas as $prog): ?>
                        <li>
                            <i class="fas fa-check-circle"></i>
                            <a href="<?= url('service/' . program_route_slug($prog['slug'])) ?>"><?= e($prog['nombre']) ?></a>
                        </li>
                    <?php endforeach; ?>
                </ul>

                <p>El Instituto de Educación Superior Público Huanta está comprometido en mejorar la calidad de la educación que ofrecemos. Como parte de este compromiso, nos encontramos actualmente inmersos en el proceso de adecuación y fortalecimiento continuo para el licenciamiento.</p>
                <p>El licenciamiento es un paso fundamental que garantiza que nuestros programas académicos y servicios cumplen con los estándares y requisitos establecidos por las autoridades educativas competentes. Gracias a este proceso, hemos asegurado que nuestros estudiantes reciban una formación de calidad y que nuestras instalaciones estén a la altura de las expectativas.</p>
                <p>Contar con el licenciamiento refleja nuestro compromiso con la excelencia académica y el desarrollo de nuestra comunidad educativa. Seguimos trabajando continuamente para mantener y superar estos estándares, consolidando así una educación sólida y de calidad para todos nuestros estudiantes.</p>
            </div>

            <div class="presentacion-media">
                <div class="media-card">
                    <img src="<?= asset('assets/images/entrada-principal.jpg') ?>" alt="Sede Principal IESTP Huanta">
                    <div class="media-badge">
                        <i class="fas fa-shield-alt"></i>
                        <h5><?= e($institucion['estado_licenciamiento']) ?></h5>
                    </div>
                </div>

                <div class="video-link-card">
                    <a href="https://iestphuanta.edu.pe/wp-content/uploads/2024/08/FBDownloader.to_An9si1NBjNlVmW4a0ukUzfTs7jNedomWGKflND3xGdd4ROdJt2df-kX8B_3FKbR3T7s5m-VECAKoFQwBAiBDmUz8_720p_HD-1.mp4" target="_blank" rel="noopener" class="btn-gradient">
                        <i class="fas fa-play-circle"></i> Video Institucional
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
