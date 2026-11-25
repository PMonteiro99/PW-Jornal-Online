<?php

/**
 * Guarda as imagens das notícias enviadas pelos jornalistas.
 *
 * As imagens ficam em public/uploads/articles/ e na base de dados guarda-se apenas
 * o caminho relativo a public/ (ex.: "uploads/articles/3f9a....jpg").
 *
 * Segurança:
 *  - o tipo é verificado pelo CONTEÚDO do ficheiro (não pelo nome nem pelo tipo enviado pelo browser);
 *  - só se aceitam JPG, PNG e WebP (SVG fica de fora, porque pode conter scripts);
 *  - o nome original é ignorado: o ficheiro recebe um nome aleatório e a extensão vem do tipo;
 *  - tamanho e dimensões são limitados.
 *
 * Compressão (se a extensão GD do PHP estiver ativa):
 *  - a imagem é redimensionada para, no máximo, 1600 px no lado maior e gravada de novo
 *    com qualidade 82 (JPG/WebP) ou compressão máxima (PNG);
 *  - os metadados (EXIF, GPS da câmara, etc.) ficam de fora e a rotação das fotos
 *    de telemóvel é corrigida;
 *  - só se usa a versão comprimida se ficar mais pequena do que a original.
 *  Sem GD, a imagem é guardada tal como foi enviada.
 */
class ImageUploader
{
    // Tamanho máximo do ficheiro (2 MB) e dimensões máximas (em píxeis)
    private const MAX_BYTES = 2 * 1024 * 1024;
    private const MAX_SIDE = 6000;

    // Compressão: lado maior final (px), qualidade (0-100) e máximo de píxeis a processar
    // (acima disto não se comprime, para não esgotar a memória do PHP)
    private const COMPRESS_SIDE = 1600;
    private const COMPRESS_QUALITY = 82;
    private const COMPRESS_MAX_PIXELS = 20000000;

    // Tipos aceites e a extensão que o ficheiro vai ter
    private const TYPES = [
        'image/jpeg' => 'jpg',
        'image/png' => 'png',
        'image/webp' => 'webp'
    ];

    // Pasta de destino, relativa a public/
    private const FOLDER = 'uploads/articles';

    /**
     * Indica se o formulário trouxe um ficheiro (o campo é opcional).
     */
    public static function hasFile(string $field = 'image'): bool
    {
        return isset($_FILES[$field])
            && is_array($_FILES[$field])
            && ($_FILES[$field]['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE;
    }

    /**
     * Valida e guarda a imagem enviada. Devolve o caminho relativo a public/.
     *
     * @throws InvalidArgumentException com uma mensagem para mostrar ao utilizador
     */
    public static function save(string $field = 'image'): string
    {
        $file = $_FILES[$field] ?? null;

        if (!is_array($file) || !is_int($file['error'] ?? null)) {
            throw new InvalidArgumentException('Não foi possível receber a imagem.');
        }

        if ($file['error'] === UPLOAD_ERR_INI_SIZE || $file['error'] === UPLOAD_ERR_FORM_SIZE) {
            throw new InvalidArgumentException('A imagem é demasiado grande (máximo 2 MB).');
        }

        if ($file['error'] !== UPLOAD_ERR_OK) {
            throw new InvalidArgumentException('Não foi possível enviar a imagem. Tenta novamente.');
        }

        $tmp = (string) $file['tmp_name'];

        // Garante que o ficheiro veio mesmo de um upload HTTP
        if (!is_uploaded_file($tmp)) {
            throw new InvalidArgumentException('Não foi possível receber a imagem.');
        }

        if (($file['size'] ?? 0) > self::MAX_BYTES || filesize($tmp) > self::MAX_BYTES) {
            throw new InvalidArgumentException('A imagem é demasiado grande (máximo 2 MB).');
        }

        // getimagesize() lê o conteúdo: se não for uma imagem verdadeira, devolve false
        $info = @getimagesize($tmp);

        if ($info === false || !isset(self::TYPES[$info['mime'] ?? ''])) {
            throw new InvalidArgumentException('Formato de imagem não permitido. Usa JPG, PNG ou WebP.');
        }

        if ($info[0] > self::MAX_SIDE || $info[1] > self::MAX_SIDE) {
            throw new InvalidArgumentException('A imagem tem dimensões a mais (máximo ' . self::MAX_SIDE . ' px).');
        }

        $folder = self::absoluteFolder();

        if (!is_dir($folder) && !mkdir($folder, 0755, true) && !is_dir($folder)) {
            throw new RuntimeException('Não foi possível criar a pasta das imagens.');
        }

        // Nome aleatório + extensão decidida por nós (nunca a que o utilizador enviou)
        $name = bin2hex(random_bytes(16)) . '.' . self::TYPES[$info['mime']];

        $destination = $folder . '/' . $name;

        // Tenta guardar uma versão comprimida; se não for possível (ou não compensar),
        // guarda-se o ficheiro original.
        if (!self::compress($tmp, $info, $destination) && !move_uploaded_file($tmp, $destination)) {
            throw new RuntimeException('Não foi possível guardar a imagem.');
        }

        @chmod($destination, 0644);

        return self::FOLDER . '/' . $name;
    }

    /**
     * Redimensiona e comprime a imagem para $destination. Devolve true se gravou uma
     * versão mais pequena do que a original; false se não foi possível ou não compensou
     * (nesse caso não fica nenhum ficheiro em $destination).
     */
    private static function compress(string $source, array $info, string $destination): bool
    {
        // Sem a extensão GD não há compressão
        if (!function_exists('imagecreatetruecolor') || $info[0] * $info[1] > self::COMPRESS_MAX_PIXELS) {
            return false;
        }

        $mime = $info['mime'];

        $loaders = [
            'image/jpeg' => 'imagecreatefromjpeg',
            'image/png' => 'imagecreatefrompng',
            'image/webp' => 'imagecreatefromwebp'
        ];

        if (!function_exists($loaders[$mime])) {
            return false;
        }

        $image = @$loaders[$mime]($source);

        if ($image === false) {
            return false;
        }

        // Fotos de telemóvel: aplicar a rotação indicada nos metadados (EXIF)
        if ($mime === 'image/jpeg' && function_exists('exif_read_data')) {
            $exif = @exif_read_data($source);
            $angles = [3 => 180, 6 => -90, 8 => 90];
            $angle = $angles[(int) ($exif['Orientation'] ?? 1)] ?? 0;

            if ($angle !== 0 && ($rotated = imagerotate($image, $angle, 0)) !== false) {
                $image = $rotated;
            }
        }

        // Reduzir (nunca aumentar) mantendo a proporção
        $width = imagesx($image);
        $height = imagesy($image);

        if (max($width, $height) > self::COMPRESS_SIDE) {
            $scale = self::COMPRESS_SIDE / max($width, $height);
            $scaled = imagescale($image, max(1, (int) round($width * $scale)), -1, IMG_BICUBIC);

            if ($scaled !== false) {
                $image = $scaled;
            }
        }

        // Manter a transparência em PNG e WebP
        imagealphablending($image, false);
        imagesavealpha($image, true);

        if ($mime === 'image/jpeg') {
            imageinterlace($image, true); // JPEG progressivo: carrega por camadas
            $saved = imagejpeg($image, $destination, self::COMPRESS_QUALITY);
        } elseif ($mime === 'image/png') {
            $saved = imagepng($image, $destination, 9);
        } else {
            $saved = function_exists('imagewebp') && imagewebp($image, $destination, self::COMPRESS_QUALITY);
        }

        // Só vale a pena se ficou mais pequena do que a original
        if (!$saved || filesize($destination) >= filesize($source)) {
            @unlink($destination);
            return false;
        }

        return true;
    }

    /**
     * Apaga uma imagem guardada por esta classe. Ignora URLs externos e qualquer
     * outro caminho (só apaga ficheiros com o formato que nós próprios criamos).
     */
    public static function delete(?string $path): void
    {
        if ($path === null || !preg_match('#^' . self::FOLDER . '/[a-f0-9]{32}\.(jpg|png|webp)$#', $path)) {
            return;
        }

        $file = __DIR__ . '/../public/' . $path;

        if (is_file($file)) {
            @unlink($file);
        }
    }

    /**
     * Apaga a imagem só se nenhuma notícia a usar. Chamar DEPOIS de eliminar ou alterar a notícia.
     * Tal como delete(), nunca toca em URLs externos nem em public/assets/ (imagens do repositório).
     * Nunca lança exceções: a notícia já foi guardada/eliminada, e uma imagem órfã não é motivo de erro.
     */
    public static function deleteIfUnused(?string $path, ArticleManager $articles): void
    {
        try {
            if ($path !== null && $path !== '' && !$articles->isImageInUse($path)) {
                self::delete($path);
            }
        } catch (Throwable $e) {
            error_log($e->getMessage());
        }
    }

    private static function absoluteFolder(): string
    {
        return __DIR__ . '/../public/' . self::FOLDER;
    }
}