<!DOCTYPE html>
<html>
<head>
   <title>Email Sender with Attachment</title>
   <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
   <div class="card p-4 shadow-sm">
      <h4 class="mb-3 text-center">📧 Send an Email with Attachment</h4>

      <?php if (isset($errors) && !empty($errors)): ?>
         <div class="alert alert-danger">
            <?php foreach ($errors as $error): ?>
               <p><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>
         </div>
      <?php endif; ?>

      <form action="<?= base_url() . 'upload'; ?>" method="post" enctype="multipart/form-data">
         <div class="mb-3">
            <label for="name" class="form-label">Your Name</label>
            <input class="form-control" type="text" name="name" id="name" required placeholder="Enter your name">
         </div>

         <div class="mb-3">
            <label for="email" class="form-label">Your Email</label>
            <input class="form-control" type="email" name="email" id="email" required placeholder="Enter your email address">
         </div>

         <div class="mb-3">
            <label for="subject" class="form-label">Subject</label>
            <input class="form-control" type="text" name="subject" id="subject" required placeholder="Enter the subject">
         </div>

         <div class="mb-3">
            <label for="message" class="form-label">Message</label>
            <textarea class="form-control" name="message" id="message" rows="5" required placeholder="Write your message here..."></textarea>
         </div>

         <div class="mb-3">
            <label for="userfile" class="form-label">Attachment (optional)</label>
            <input class="form-control" type="file" name="userfile" id="userfile">
            <small class="text-muted">Allowed: JPG, PNG, PDF, DOCX (Max: 5MB)</small>
         </div>

         <div class="text-center mt-4">
            <button type="submit" class="btn btn-primary px-4">📤 Send Email</button>
         </div>
      </form>
   </div>
</div>

</body>
</html>
