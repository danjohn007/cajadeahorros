<?php
/**
 * Generador mínimo de PDF para reportes (A4, Helvetica), sin librerías externas.
 * Las coordenadas se dan desde arriba de la página, en puntos.
 */
class SimplePdf {
    const ANCHO = 595.28;
    const ALTO = 841.89;
    const MARGEN = 40;

    // Anchos AFM de Helvetica y Helvetica-Bold para los caracteres 32..126
    const W = [278,278,355,556,556,889,667,191,333,333,389,584,278,333,278,278,556,556,556,556,556,556,556,556,556,556,278,278,584,584,584,556,1015,667,667,722,722,667,611,778,722,278,500,667,556,833,722,778,667,778,722,667,611,722,667,944,667,667,611,278,278,278,469,556,333,556,556,500,556,556,278,556,556,222,222,500,222,833,556,556,556,556,333,500,278,556,500,722,500,500,500,334,260,334,584];
    const WB = [278,333,474,556,556,889,722,238,333,333,389,584,278,333,278,278,556,556,556,556,556,556,556,556,556,556,333,333,584,584,584,611,975,722,722,722,722,667,611,778,722,278,556,722,611,833,722,778,667,778,722,667,611,722,667,944,667,667,611,333,278,333,584,556,333,556,611,556,611,556,333,611,611,278,278,556,278,889,611,611,611,611,389,556,333,611,556,778,556,556,500,389,280,389,584];

    private $paginas = [];
    private $buffer = '';
    private $pie;
    public $y = self::MARGEN;

    public function __construct($pie = '') {
        $this->pie = $pie;
    }

    public function util() {
        return self::ANCHO - 2 * self::MARGEN;
    }

    private static function codificar($texto) {
        $texto = str_replace(["\r", "\n", "\t"], ' ', (string)$texto);
        if (function_exists('mb_convert_encoding')) {
            return mb_convert_encoding($texto, 'Windows-1252', 'UTF-8');
        }
        return (string)iconv('UTF-8', 'Windows-1252//TRANSLIT', $texto);
    }

    private static function ancho($bytes, $tam, $negrita) {
        $tabla = $negrita ? self::WB : self::W;
        // Las letras acentuadas miden como su letra base
        $base = strtr($bytes, "\xC1\xC9\xCD\xD3\xDA\xD1\xDC\xE1\xE9\xED\xF3\xFA\xF1\xFC", "AEIOUNUaeiounu");
        $total = 0;
        for ($i = 0, $n = strlen($base); $i < $n; $i++) {
            $total += $tabla[ord($base[$i]) - 32] ?? 556;
        }
        return $total * $tam / 1000;
    }

    private static function rgb($hex) {
        $hex = ltrim((string)$hex, '#');
        if (!preg_match('/^[0-9a-f]{6}$/i', $hex)) $hex = '6b7280';
        return sprintf('%.3F %.3F %.3F', hexdec(substr($hex, 0, 2)) / 255, hexdec(substr($hex, 2, 2)) / 255, hexdec(substr($hex, 4, 2)) / 255);
    }

    public function rect($x, $y, $w, $h, $color) {
        $this->buffer .= sprintf("%s rg %.2F %.2F %.2F %.2F re f\n", self::rgb($color), $x, self::ALTO - $y - $h, $w, $h);
    }

    /** @param string $alinear izq|der|centro, respecto a la caja [x, x + w] */
    public function texto($x, $y, $texto, $tam = 10, $negrita = false, $color = '#111827', $w = null, $alinear = 'izq') {
        $bytes = self::codificar($texto);
        if ($w !== null) {
            if (self::ancho($bytes, $tam, $negrita) > $w) {
                while ($bytes !== '' && self::ancho($bytes . '...', $tam, $negrita) > $w) $bytes = substr($bytes, 0, -1);
                $bytes .= '...';
            }
            $sobra = $w - self::ancho($bytes, $tam, $negrita);
            if ($alinear === 'der') $x += $sobra;
            if ($alinear === 'centro') $x += $sobra / 2;
        }
        $bytes = str_replace(['\\', '(', ')'], ['\\\\', '\\(', '\\)'], $bytes);
        $this->buffer .= sprintf("BT /%s %.1F Tf %s rg %.2F %.2F Td (%s) Tj ET\n",
            $negrita ? 'F2' : 'F1', $tam, self::rgb($color), $x, self::ALTO - $y - $tam * 0.8, $bytes);
    }

    public function salto() {
        $this->paginas[] = $this->buffer;
        $this->buffer = '';
        $this->y = self::MARGEN;
    }

    /** Cambia de página si no caben $alto puntos */
    public function reservar($alto) {
        if ($this->y + $alto > self::ALTO - self::MARGEN - 20) {
            $this->salto();
            return true;
        }
        return false;
    }

    public function encabezado($titulo, $subtitulo, $color) {
        $this->rect(0, 0, self::ANCHO, 80, $color);
        $this->texto(self::MARGEN, 24, $titulo, 18, true, '#ffffff', $this->util());
        $this->texto(self::MARGEN, 52, $subtitulo, 10, false, '#ffffff', $this->util());
        $this->y = 100;
    }

    public function seccion($titulo) {
        $this->reservar(80);
        $this->y += 10;
        $this->texto(self::MARGEN, $this->y, $titulo, 13, true);
        $this->rect(self::MARGEN, $this->y + 17, $this->util(), 0.8, '#9ca3af');
        $this->y += 27;
    }

    public function parrafo($texto, $tam = 10, $color = '#374151') {
        $linea = '';
        $lineas = [];
        foreach (preg_split('/\s+/', trim((string)$texto)) as $palabra) {
            $prueba = $linea === '' ? $palabra : $linea . ' ' . $palabra;
            if ($linea !== '' && self::ancho(self::codificar($prueba), $tam, false) > $this->util()) {
                $lineas[] = $linea;
                $linea = $palabra;
            } else {
                $linea = $prueba;
            }
        }
        $lineas[] = $linea;
        foreach ($lineas as $l) {
            $this->reservar($tam + 4);
            $this->texto(self::MARGEN, $this->y, $l, $tam, false, $color);
            $this->y += $tam + 4;
        }
        $this->y += 4;
    }

    /** @param array $datos [etiqueta => valor], en filas de tres */
    public function indicadores(array $datos) {
        $w = ($this->util() - 16) / 3;
        foreach (array_chunk($datos, 3, true) as $fila) {
            $this->reservar(52);
            $x = self::MARGEN;
            foreach ($fila as $etiqueta => $valor) {
                $this->rect($x, $this->y, $w, 44, '#f3f4f6');
                $this->texto($x + 8, $this->y + 7, $etiqueta, 8, false, '#4b5563', $w - 16);
                $this->texto($x + 8, $this->y + 22, $valor, 14, true, '#111827', $w - 16);
                $x += $w + 8;
            }
            $this->y += 52;
        }
    }

    /**
     * @param array $columnas [[título, proporción del ancho, 'izq'|'der'], ...]
     * @param array $filas    cada fila con un valor por columna, ya formateado
     */
    public function tabla(array $columnas, array $filas, $vacio = 'Sin registros') {
        $cabecera = function () use ($columnas) {
            $this->rect(self::MARGEN, $this->y, $this->util(), 18, '#e5e7eb');
            $x = self::MARGEN;
            foreach ($columnas as $c) {
                $w = $c[1] * $this->util();
                $this->texto($x + 5, $this->y + 5, $c[0], 8.5, true, '#111827', $w - 10, $c[2] ?? 'izq');
                $x += $w;
            }
            $this->y += 18;
        };
        if (!$filas) {
            $this->parrafo($vacio, 9, '#6b7280');
            return;
        }
        $this->reservar(36);
        $cabecera();
        foreach ($filas as $fila) {
            if ($this->reservar(17)) $cabecera();
            $x = self::MARGEN;
            foreach (array_values($fila) as $i => $valor) {
                $w = $columnas[$i][1] * $this->util();
                $this->texto($x + 5, $this->y + 4, $valor, 9, false, '#111827', $w - 10, $columnas[$i][2] ?? 'izq');
                $x += $w;
            }
            $this->rect(self::MARGEN, $this->y + 16.5, $this->util(), 0.4, '#d1d5db');
            $this->y += 17;
        }
        $this->y += 6;
    }

    /** Barras horizontales: [[etiqueta, valor, color opcional], ...] */
    public function barras(array $datos, $vacio = 'Sin registros') {
        if (!$datos) {
            $this->parrafo($vacio, 9, '#6b7280');
            return;
        }
        $total = array_sum(array_column($datos, 1));
        $max = max(array_column($datos, 1));
        $zona = $this->util() - 240;
        foreach ($datos as $d) {
            $this->reservar(16);
            $this->texto(self::MARGEN, $this->y + 2, $d[0], 9, false, '#111827', 135);
            $w = $max > 0 ? $zona * $d[1] / $max : 0;
            $this->rect(self::MARGEN + 140, $this->y + 1, $zona, 10, '#f3f4f6');
            if ($w > 0) $this->rect(self::MARGEN + 140, $this->y + 1, max(1, $w), 10, $d[2] ?? '#1e40af');
            $pct = $total > 0 ? number_format($d[1] / $total * 100, 1) . '%' : '0.0%';
            $this->texto(self::MARGEN + 140 + $zona + 8, $this->y + 2, number_format($d[1]) . "  ($pct)", 9, false, '#374151', 90);
            $this->y += 16;
        }
        $this->y += 6;
    }

    /** Devuelve el documento completo */
    public function salida() {
        $paginas = array_merge($this->paginas, [$this->buffer]);
        $total = count($paginas);
        $objetos = [
            1 => '<< /Type /Catalog /Pages 2 0 R >>',
            3 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica /Encoding /WinAnsiEncoding >>',
            4 => '<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica-Bold /Encoding /WinAnsiEncoding >>'
        ];
        $hijos = [];
        foreach ($paginas as $i => $contenido) {
            $this->buffer = '';
            $this->texto(self::MARGEN, self::ALTO - 30, $this->pie, 8, false, '#6b7280', $this->util() - 90);
            $this->texto(self::ANCHO - self::MARGEN - 80, self::ALTO - 30, 'Página ' . ($i + 1) . ' de ' . $total, 8, false, '#6b7280', 80, 'der');
            $contenido .= $this->buffer;

            $pagina = 5 + $i * 2;
            $hijos[] = "$pagina 0 R";
            $objetos[$pagina] = sprintf('<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /Font << /F1 3 0 R /F2 4 0 R >> >> /Contents %d 0 R >>',
                self::ANCHO, self::ALTO, $pagina + 1);
            $objetos[$pagina + 1] = '<< /Length ' . strlen($contenido) . " >>\nstream\n" . $contenido . "endstream";
        }
        $objetos[2] = '<< /Type /Pages /Kids [' . implode(' ', $hijos) . "] /Count $total >>";
        ksort($objetos);

        $pdf = "%PDF-1.4\n%\xE2\xE3\xCF\xD3\n";
        $posiciones = [];
        foreach ($objetos as $n => $cuerpo) {
            $posiciones[$n] = strlen($pdf);
            $pdf .= "$n 0 obj\n$cuerpo\nendobj\n";
        }
        $xref = strlen($pdf);
        $pdf .= "xref\n0 " . (count($objetos) + 1) . "\n0000000000 65535 f \n";
        foreach ($posiciones as $p) $pdf .= sprintf("%010d 00000 n \n", $p);
        $pdf .= 'trailer << /Size ' . (count($objetos) + 1) . " /Root 1 0 R >>\nstartxref\n$xref\n%%EOF";
        return $pdf;
    }
}
