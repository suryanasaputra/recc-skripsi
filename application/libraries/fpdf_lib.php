<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once APPPATH . 'third_party/fpdf/fpdf.php';

class Fpdf_lib extends FPDF
{

    public function __construct()
    {
        parent::__construct();
    }

    public function header()
    {
        // Implementasi header
    }

    public function footer()
    {
        // Implementasi footer
    }

    // Tambahkan metode khusus lainnya sesuai kebutuhan

}
