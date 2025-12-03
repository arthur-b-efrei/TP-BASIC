<?php
require __DIR__.'/utils.php';
start_session();

if (empty($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

// Configuration de sécurité pour les uploads
define('UPLOAD_MAX_SIZE', 5 * 1024 * 1024); // 5 Mo max
define('UPLOAD_ALLOWED_EXTENSIONS', ['jpg', 'jpeg', 'png', 'gif', 'pdf']);
define('UPLOAD_ALLOWED_MIMES', [
    'image/jpeg',
    'image/png',
    'image/gif',
    'application/pdf'
]);
define('UPLOAD_DIR', __DIR__.'/uploads/');

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Vérification CSRF
    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {
        $msg = get_generic_error('csrf');
    } elseif (isset($_FILES['file'])) {
        $file = $_FILES['file'];
        
        // Vérifier les erreurs d'upload
        if ($file['error'] !== UPLOAD_ERR_OK) {
            $msg = get_generic_error('upload');
        }
        // Vérifier la taille
        elseif ($file['size'] > UPLOAD_MAX_SIZE) {
            $msg = 'Le fichier est trop volumineux';
        }
        // Vérifier l'extension
        else {
            $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
            if (!in_array($ext, UPLOAD_ALLOWED_EXTENSIONS)) {
                $msg = 'Type de fichier non autorisé';
            }
            // Vérifier le type MIME réel
            elseif (!in_array($file['type'], UPLOAD_ALLOWED_MIMES)) {
                $msg = 'Type de fichier non autorisé';
            }
            // Vérification supplémentaire avec finfo
            else {
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $file['tmp_name']);
                finfo_close($finfo);
                
                if (!in_array($mime, UPLOAD_ALLOWED_MIMES)) {
                    $msg = 'Type de fichier non autorisé';
                }
                else {
                    // Générer un nom de fichier sécurisé
                    $safeName = bin2hex(random_bytes(16)) . '.' . $ext;
                    $dest = UPLOAD_DIR . $safeName;
                    
                    if (move_uploaded_file($file['tmp_name'], $dest)) {
                        $msg = 'Fichier uploadé avec succès';
                    } else {
                        $msg = get_generic_error('upload');
                    }
                }
            }
        }
    }
}
?>
<!doctype html>
<html>
<head><title>Upload – Basic</title></head>
<body>
<h2>File upload (basic)</h2>
<p><?= htmlspecialchars($msg) ?></p>
<form method="post" enctype="multipart/form-data">
    <input type="hidden" name="csrf_token" value="<?= generate_csrf_token() ?>">
    Choose file: <input type="file" name="file"><br>
    <button type="submit">Upload</button>
</form>
<p><a href="dashboard.php">Back to dashboard</a></p>
</body>
</html>