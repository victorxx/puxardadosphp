<?php
// URL da página que você quer puxar
$url = 'https://exemplo.com/pagina.html';

// Puxar o conteúdo da página externa
$html = file_get_contents($url);

// Novo título exclusivo
$tituloExclusivo = 'Título Exclusivo para SEO';

// Substitui o conteúdo da tag <title>
$html = preg_replace('/<title>(.*?)<\/title>/i', '<title>' . $tituloExclusivo . '</title>', $html);

// Parágrafo original (conteúdo único para SEO)
$paragrafoExtra = '<p style="background:#f9f9f9;padding:10px;border-left:4px solid #ccc;">
    Este conteúdo foi cuidadosamente revisado e complementado para oferecer uma experiência mais rica ao leitor. 
    Adicionamos informações relevantes e insights originais para garantir um material exclusivo neste site.
</p>';

// Insere o parágrafo antes do fechamento da tag </body>
$html = str_replace('</body>', $paragrafoExtra . '</body>', $html);

// Exibe o HTML final
echo $html;
?>
