<!DOCTYPE html>
<html>
<head>
   <title>Email Sent Successfully</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
   <div class="card p-4 shadow-sm text-center">
      <h3 class="text-success mb-3">✅ Email Sent Successfully!</h3>

      <p><strong>From:</strong> <?= htmlspecialchars($name) ?> (<?= htmlspecialchars($email) ?>)</p>
      <p><strong>Subject:</strong> <?= htmlspecialchars($subject) ?></p>
      <p><strong>Message:</strong><br><?= nl2br(htmlspecialchars($message)) ?></p>

      <?php if (!empty($filename) && $filename !== 'No file'): ?>
         <hr>
         <p><strong>Attached File:</strong> <?= htmlspecialchars($filename) ?></p>
         <?php $file_url = base_url() . 'public/uploads/' . rawurlencode($filename); ?>
         <a href="<?= $file_url; ?>" target="_blank" class="btn btn-outline-success">📂 View Attachment</a>
      <?php endif; ?>

      <hr>
      <a href="<?= site_url('upload'); ?>" class="btn btn-secondary mt-2">Send Another Email</a>
   </div>
</div>

</body>
</html>
