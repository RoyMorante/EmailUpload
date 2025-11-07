<?php
defined('PREVENT_DIRECT_ACCESS') OR exit('No direct script access allowed');

class EmailController extends Controller {
    
    public function __construct()
    {
        parent::__construct();
        $this->call->helper(['mail', 'url']);
    }

    public function upload()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // ✅ Collect form data
            $name    = $this->io->post('name');
            $email   = $this->io->post('email');
            $subject = $this->io->post('subject');
            $message = $this->io->post('message');

            $attachmentPath = null;

            // ✅ Handle file upload (if file is provided)
            if (!empty($_FILES['userfile']['name'])) {
                $this->call->library('upload', $_FILES['userfile']);
                $this->upload
                    ->set_dir('public/uploads')                   // upload directory
                    ->allowed_extensions(['jpg', 'png', 'pdf', 'docx'])
                    ->allowed_mimes(['image/jpeg', 'image/png', 'application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'])
                    ->max_size(5)                                 // 5 MB max
                    ->is_image(false)
                    ->encrypt_name();

                if ($this->upload->do_upload()) {
                    $attachmentPath = 'public/uploads/' . $this->upload->get_filename();
                } else {
                    $data['errors'] = $this->upload->get_errors();
                    return $this->call->view('email_form', $data);
                }
            }

            // ✅ Send the email with helper
            $result = mail_helper($name, $email, $subject, $message, $attachmentPath);

            if ($result === true) {
                $data = [
                    'filename' => basename($attachmentPath ?? 'No file'),
                    'name'     => $name,
                    'email'    => $email,
                    'subject'  => $subject,
                    'message'  => $message
                ];
                $this->call->view('upload_success', $data);
            } else {
                $data['errors'] = [$result];
                $this->call->view('email_form', $data);
            }

        } else {
            // ✅ Show form for the first time
            $this->call->view('email_form');
        }
    }
}
