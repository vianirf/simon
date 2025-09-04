<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelurahan extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
    	$this->load->library('xmlrpc');
    	$this->load->library('xmlrpcs');
	}

	public function index()
	{
		$headeraaaa = array(
		'server' 	=> 'http://eis.dinkes.jakarta.go.id/kpldhks/iks-api/master/kelurahan',
		'x-user' 	=> '317505',
		'x-key' 	=> md5(317505),
		'x-auth' 	=> '$2y$10$wnudBW3apv9ECayoiML0ouTL6kdBN9vVoh7hWH2yt.ZHrhDjJ560W' // or 'digest'
		);

		$ch = curl_init();
		curl_setopt($ch, CURLOPT_URL,"http://eis.dinkes.jakarta.go.id/kpldhks/iks-api/master/kelurahan");
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

		$headers = [
		    'x-user: 317505',
		    'x-key: '.md5(317505),
		    'x-auth: $2y$10$wnudBW3apv9ECayoiML0ouTL6kdBN9vVoh7hWH2yt.ZHrhDjJ560W',
		    'Accept: text/html,application/xhtml+xml,application/xml;q=0.9,*/*;q=0.8',
		    'Accept-Encoding: gzip, deflate',
		    'Accept-Language: en-US,en;q=0.5',
		    'Cache-Control: no-cache',
		    'Content-Type: application/x-www-form-urlencoded; charset=utf-8',
		    'Host: www.example.com',
		    'Referer: http://www.example.com/index.php', //Your referrer address
		    'User-Agent: Mozilla/5.0 (X11; Ubuntu; Linux i686; rv:28.0) Gecko/20100101 Firefox/28.0',
		    'X-MicrosoftAjax: Delta=true'
		];

		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

		$server_output = curl_exec ($ch);

		curl_close ($ch);

		print  $server_output ;
	}

	// Kelurahan
	public function dua()
	{
		header('Content-Type: application/json');
		$curl = curl_init();
		$xauth = '$2y$10$wnudBW3apv9ECayoiML0ouTL6kdBN9vVoh7hWH2yt.ZHrhDjJ560W';
		curl_setopt_array($curl, array(
		  CURLOPT_URL => "http://eis.dinkes.jakarta.go.id/kpldhks/iks-api/master/kelurahan",
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "GET",
		  CURLOPT_HTTPHEADER => array(
		    'x-user: 317505',
		    'x-key: '.md5(317505),
		    'x-auth: '.$xauth
		  ),
		));
		$response 	= curl_exec($curl);
		$err 		= curl_error($curl);
		curl_close($curl);
		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}

	// List RW Kelurahan
	public function tiga($kelurahan_id)
	{
		header('Content-Type: application/json');
		// contoh $kelurahan = '3175051001';
		$curl = curl_init();
		$xauth = '$2y$10$wnudBW3apv9ECayoiML0ouTL6kdBN9vVoh7hWH2yt.ZHrhDjJ560W';
		curl_setopt_array($curl, array(
		  CURLOPT_URL => "http://eis.dinkes.jakarta.go.id/kpldhks/iks-api/master/rw?kelurahan=".$kelurahan_id,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "GET",
		  CURLOPT_HTTPHEADER => array(
		    'x-user: 317505',
		    'x-key: '.md5(317505),
		    'x-auth: '.$xauth
		  ),
		));
		$response = curl_exec($curl);
		$err = curl_error($curl);
		curl_close($curl);
		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}

	// IKS Kecamatan
	public function empat()
	{
		header('Content-Type: application/json');
		$curl = curl_init();
		$xauth = '$2y$10$wnudBW3apv9ECayoiML0ouTL6kdBN9vVoh7hWH2yt.ZHrhDjJ560W';
		curl_setopt_array($curl, array(
		  CURLOPT_URL => "http://eis.dinkes.jakarta.go.id/kpldhks/iks-api/iks/kecamatan",
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "GET",
		  CURLOPT_HTTPHEADER => array(
		    'x-user: 317505',
		    'x-key: '.md5(317505),
		    'x-auth: '.$xauth
		  ),
		));
		$response = curl_exec($curl);
		$err = curl_error($curl);
		curl_close($curl);
		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}

	
	// IKS kelurahan
	public function lima($kelurahan_id)
	{
		header('Content-Type: application/json');
		// $kelurahan = '3175051001';
		$curl = curl_init();
		$xauth = '$2y$10$wnudBW3apv9ECayoiML0ouTL6kdBN9vVoh7hWH2yt.ZHrhDjJ560W';
		curl_setopt_array($curl, array(
		  CURLOPT_URL => "http://eis.dinkes.jakarta.go.id/kpldhks/iks-api/iks/kelurahan?kelurahan=".$kelurahan_id,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "GET",
		  CURLOPT_HTTPHEADER => array(
		    'x-user: 317505',
		    'x-key: '.md5(317505),
		    'x-auth: '.$xauth
		  ),
		));
		$response = curl_exec($curl);
		$err = curl_error($curl);
		curl_close($curl);
		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}

	// IKS kelurahan dan rw
	public function enam($kelurahan_id,$rw)
	{
		header('Content-Type: application/json');
		// $kelurahan = '3175051001';
		// rw 			= 3;
		$curl = curl_init();
		$xauth = '$2y$10$wnudBW3apv9ECayoiML0ouTL6kdBN9vVoh7hWH2yt.ZHrhDjJ560W';
		curl_setopt_array($curl, array(
		  CURLOPT_URL => "http://eis.dinkes.jakarta.go.id/kpldhks/iks-api/iks/rw?kelurahan=".$kelurahan_id."&rw=".$rw,
		  CURLOPT_RETURNTRANSFER => true,
		  CURLOPT_ENCODING => "",
		  CURLOPT_MAXREDIRS => 10,
		  CURLOPT_TIMEOUT => 30,
		  CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
		  CURLOPT_CUSTOMREQUEST => "GET",
		  CURLOPT_HTTPHEADER => array(
		    'x-user: 317505',
		    'x-key: '.md5(317505),
		    'x-auth: '.$xauth
		  ),
		));
		$response = curl_exec($curl);
		$err = curl_error($curl);
		curl_close($curl);
		if ($err) {
		  echo "cURL Error #:" . $err;
		} else {
		  echo $response;
		}
	}
}

/* End of file Kelurahan.php */
/* Location: ./application/controllers/api/Kelurahan.php */