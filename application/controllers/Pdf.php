<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pdf extends CI_Controller {

	public function index()
	{
		$mpdf = new \Mpdf\Mpdf();
		$html = $this->load->view('pdf',[],true);
		$mpdf->WriteHTML($html);
		$mpdf->Output(); // opens in browser
		//$mpdf->Output('arjun.pdf','D'); // it downloads the file into the user system, with give name
	}

}

/* End of file Pdf.php */
/* Location: ./application/controllers/Pdf.php */