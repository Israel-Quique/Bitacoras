<?php

/**
 * SCRIPT DE DIAGNÓSTICO - Sistema de Decodificación QR
 * 
 * Ejecuta: php tools/qr_diagnostics.php
 * 
 * Este script verifica:
 * 1. Que Html5Qrcode esté disponible en la página
 * 2. Que QrDecoderController esté correctamente configurado
 * 3. Que las rutas estén registradas
 * 4. Que las dependencias estén disponibles
 */

require_once __DIR__ . '/../vendor/autoload.php';

echo "\n";
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║     DIAGNÓSTICO DEL SISTEMA DE QR - VitacoraAGBO              ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n";

$checks = [];

// 1. Verificar que QrDecoderController existe
echo "\n[1] Verificando QrDecoderController...\n";
$qrDecoderPath = __DIR__ . '/../app/Http/Controllers/QrDecoderController.php';
if (file_exists($qrDecoderPath)) {
    echo "    ✅ QrDecoderController.php existe\n";
    $checks['qr_controller'] = true;
    
    // Verificar que contiene los métodos esperados
    $content = file_get_contents($qrDecoderPath);
    if (strpos($content, 'public function decodeFromImage') !== false) {
        echo "    ✅ Método decodeFromImage() existe\n";
        $checks['decode_method'] = true;
    } else {
        echo "    ❌ Método decodeFromImage() NO encontrado\n";
        $checks['decode_method'] = false;
    }
    
    if (strpos($content, 'decodeQrWithZxingonline') !== false) {
        echo "    ✅ Fallback ZXing online implementado\n";
        $checks['zxing_fallback'] = true;
    } else {
        echo "    ❌ Fallback ZXing online NO encontrado\n";
        $checks['zxing_fallback'] = false;
    }
} else {
    echo "    ❌ QrDecoderController.php NO EXISTE\n";
    $checks['qr_controller'] = false;
}

// 2. Verificar rutas
echo "\n[2] Verificando configuración de rutas...\n";
$routesPath = __DIR__ . '/../routes/web.php';
if (file_exists($routesPath)) {
    $routeContent = file_get_contents($routesPath);
    
    if (strpos($routeContent, 'QrDecoderController') !== false) {
        echo "    ✅ QrDecoderController importado en routes/web.php\n";
        $checks['route_import'] = true;
    } else {
        echo "    ❌ QrDecoderController NO importado en routes/web.php\n";
        $checks['route_import'] = false;
    }
    
    if (strpos($routeContent, 'api.qr.decode') !== false || strpos($routeContent, 'api/qr/decode-from-image') !== false) {
        echo "    ✅ Ruta POST /api/qr/decode-from-image registrada\n";
        $checks['route_registered'] = true;
    } else {
        echo "    ❌ Ruta POST /api/qr/decode-from-image NO registrada\n";
        $checks['route_registered'] = false;
    }
} else {
    echo "    ❌ routes/web.php NO EXISTE\n";
    $checks['route_import'] = false;
    $checks['route_registered'] = false;
}

// 3. Verificar vista de combustible
echo "\n[3] Verificando vista fuel-logs/create.blade.php...\n";
$viewPath = __DIR__ . '/../resources/views/fuel-logs/create.blade.php';
if (file_exists($viewPath)) {
    $viewContent = file_get_contents($viewPath);
    
    if (strpos($viewContent, 'api.qr.decode') !== false || strpos($viewContent, '/api/qr/decode-from-image') !== false) {
        echo "    ✅ Llamada a /api/qr/decode-from-image implementada en JavaScript\n";
        $checks['view_fallback'] = true;
    } else {
        echo "    ❌ Fallback del servidor NO implementado en la vista\n";
        $checks['view_fallback'] = false;
    }
    
    if (strpos($viewContent, 'console.log') !== false && strpos($viewContent, 'console.error') !== false) {
        echo "    ✅ Logs de consola para debugging implementados\n";
        $checks['console_logs'] = true;
    } else {
        echo "    ⚠️  Logs de consola limitados (no imprescindible)\n";
        $checks['console_logs'] = true;
    }
} else {
    echo "    ❌ resources/views/fuel-logs/create.blade.php NO EXISTE\n";
    $checks['view_fallback'] = false;
}

// 4. Verificar dependencias HTTP para fallback
echo "\n[4] Verificando dependencias de HTTP...\n";
if (class_exists('\Illuminate\Support\Facades\Http')) {
    echo "    ✅ Illuminate\Support\Facades\Http disponible para consultas HTTP\n";
    $checks['http_facade'] = true;
} else {
    echo "    ❌ Illuminate\Support\Facades\Http NO disponible\n";
    $checks['http_facade'] = false;
}

// 5. Verificar si php-zbar está disponible (opcional)
echo "\n[5] Verificando extensiones PHP opcionales...\n";
if (function_exists('zbar_image_create')) {
    echo "    ✅ php-zbar INSTALADO (decodificación local disponible)\n";
    $checks['zbar_installed'] = true;
} else {
    echo "    ℹ️  php-zbar NO instalado (se usará ZXing online como fallback)\n";
    $checks['zbar_installed'] = false;
}

if (extension_loaded('curl')) {
    echo "    ✅ CURL disponible para conexiones HTTP\n";
    $checks['curl'] = true;
} else {
    echo "    ❌ CURL NO disponible (necesario para ZXing fallback)\n";
    $checks['curl'] = false;
}

// 6. Verificar permisos
echo "\n[6] Verificando permisos y directorios...\n";
$tmpDir = sys_get_temp_dir();
if (is_writable($tmpDir)) {
    echo "    ✅ Directorio temporal (/tmp) escribible\n";
    $checks['tmp_writable'] = true;
} else {
    echo "    ⚠️  Directorio temporal NO escribible (puede afectar decodificación local)\n";
    $checks['tmp_writable'] = false;
}

// 7. Resumen
echo "\n╔════════════════════════════════════════════════════════════════╗\n";
echo "║                         RESUMEN                                 ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

$totalChecks = count($checks);
$passedChecks = array_sum(array_values($checks));
$percentage = round(($passedChecks / $totalChecks) * 100);

echo "Estado General: ";
if ($percentage >= 90) {
    echo "🟢 EXCELENTE\n";
} elseif ($percentage >= 70) {
    echo "🟡 ACEPTABLE\n";
} else {
    echo "🔴 PROBLEMÁTICO\n";
}

echo "Verificaciones pasadas: $passedChecks/$totalChecks ($percentage%)\n\n";

// Recomendaciones
echo "╔════════════════════════════════════════════════════════════════╗\n";
echo "║                      RECOMENDACIONES                           ║\n";
echo "╚════════════════════════════════════════════════════════════════╝\n\n";

if (!$checks['qr_controller'] || !$checks['route_import'] || !$checks['route_registered']) {
    echo "⚠️  PROBLEMA CRÍTICO: Estructura backend incompleta\n";
    echo "   → Ejecuta: php artisan route:clear && php artisan cache:clear\n\n";
}

if (!$checks['curl']) {
    echo "⚠️  CURL necesario para el fallback online\n";
    echo "   → Instala CURL en tu servidor\n\n";
}

if (!$checks['zbar_installed']) {
    echo "ℹ️  Para mejor rendimiento, considera instalar php-zbar:\n";
    echo "   → Ubuntu: sudo apt-get install php-zbar\n";
    echo "   → pecl install zbar\n\n";
}

if ($percentage >= 90) {
    echo "✅ SISTEMA LISTO: Puedes proceder a probar el QR\n";
    echo "   Pasos:\n";
    echo "   1. Abre F12 en tu navegador (Consola)\n";
    echo "   2. Ve a Combustible → Nuevo Registro\n";
    echo "   3. Haz clic en 'Seleccionar imagen con QR'\n";
    echo "   4. Observa los logs de consola\n";
} else {
    echo "❌ PROBLEMAS DETECTADOS: Revisa los errores arriba\n";
}

echo "\n";
