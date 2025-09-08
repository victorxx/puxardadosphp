<?php
// URL da página que você quer puxar
$url = 'https://espiritosantoes-com-brprincipal.pages.dev/170';

// Puxar o conteúdo da página externa
$html = file_get_contents($url);

// Novo título exclusivo
$tituloExclusivo = 'Vitória Agora: As Notícias Que Movem o Espírito Santo';

// Substitui o conteúdo da tag <title>
$html = preg_replace('/<title>(.*?)<\/title>/i', '<title>' . $tituloExclusivo . '</title>', $html);

// Parágrafo original (conteúdo único para SEO)
$paragrafoExtra = '<p style="background:#f9f9f9;padding:10px;border-left:4px solid #ccc;">
Capixaba de verdade sente no peito o orgulho de viver em uma terra que pulsa cultura, trabalho e beleza!
Das praias de Vila Velha às montanhas de Domingos Martins, passando pelo calor humano de Vitória — o Espírito Santo é mais do que um ponto no mapa: é força, história e identidade!
Aqui, a notícia corre com a brisa do mar e a firmeza das montanhas. Se é importante para o Espírito Santo, está aqui!
</p>';

// Insere o parágrafo antes do fechamento da tag </body>
$html = str_replace('</body>', $paragrafoExtra . '</body>', $html);

// Exibe o HTML final
echo $html;
?>
