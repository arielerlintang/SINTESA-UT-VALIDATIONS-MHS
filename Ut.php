function daftar_syarat(){

		if (!periode_daftar_seminar()) {
			$this->session->set_flashdata("pesan_gagal", "Tidak waktunya Pendaftaran Seminar");
			redirect("dashboard");
		}
		// Validasi Bulan Mei

		$nim_mhs = $_SESSION['mhs']['nim_mhs'];
		$data['berkas'] = $this->Mlampiran->tampil_lampiran_ut();
		$data['tesis'] = $this->Mtesis->tampil_tesis_mhs_diterima($nim_mhs);


		$cekut = $this->Mut->cek_terdaftar($nim_mhs);
		if (!empty($cekut)) {
			$this->session->set_flashdata('pesan_gagal', 'Anda sudah terdaftar Ujian Tesis');
			redirect('ut','refresh');
		}


		$ch = curl_init();
		$headers = [ 'Authorization: '.$this->config->item("key_api")];

		curl_setopt($ch, CURLOPT_URL, $this->config->item("base_api")."/check_prasyarat");
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, array('nim' => $nim_mhs));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$server_output = curl_exec($ch);
		curl_close($ch);
		$data['pesan'] = json_decode($server_output, TRUE);
		if ($data['tesis']['rp_tesis']=="ada") {
			$data['pesan']['RPChecked'] = 1;
		}
		if ($data['tesis']['is_tesis']=="ada") {
			$data['pesan']['ISChecked'] = 1;
		}
		if ($data['tesis']['th_tesis']=="ada") {
			$data['pesan']['THChecked'] = 1;
		}

		if ($this->session->userdata('mhs')['nim_mhs']=='25.55.1999') {
			$data['pesan']['THChecked'] = 1;
		}

		$this->load->view("header");
		$this->load->view("ut_daftar_syarat",$data);
		$this->load->view("footer");		
	}
	function daftar_judul() {
		$mhs = $this->session->userdata('mhs');
		$nim_mhs = $mhs['nim_mhs'];

		// Validasi apakah sudah menyelesaikan catatan shpt ?
		// $cek_shpt = $this->Mshpt->tampil_shpt_mhs($nim_mhs);
		// if (!empty($cek_shpt)) {
		// 	$cek_catatan_shpt = $this->Mshpt->tampil_catatan_shpt_mhs($cek_shpt['id_shpt']);

		// 	if ($cek_catatan_shpt == "gagal") {
		// 		$this->session->set_flashdata("pesan_gagal", "Selesaikan dahulu semua revisi SHPT dari dosen penguji Anda.");
		// 		redirect("shpt");
		// 		return;
		// 	}
		// }

		$alih = $this->Malih->detail($nim_mhs);
		$is_alih_diterima = (
			!empty($alih) &&
			isset($alih['status_alih']) &&
			$alih['status_alih'] == 'diterima'
		);
		if (!periode_daftar_seminar()) {
			$this->session->set_flashdata("pesan_gagal", "Tidak waktunya pendaftaran seminar.");
			redirect("dashboard");
			return;
		}

		$data['tesis'] = $this->Mtesis->tampil_tesis_mhs_diterima($nim_mhs);



		$id_tesis = $data['tesis']['id_tesis'];
		if (empty($data['tesis'])) {
			$this->session->set_flashdata('pesan_gagal', 'Anda belum memiliki tesis yang diterima');
		}

		$dosbing = $this->Mdosbing->tampil_dosbing_tesis($id_tesis);
		$dosbing_ut_tidak = "";
		foreach ($dosbing as $ku => $luk) {
			if ($luk['setuju_ut_dosbing']=='belum') {
				$dosbing_ut_tidak.= " ".$luk['nama_dosbing']." ";
			}
		}

		// if (!empty($dosbing_ut_tidak)) {
		// 	$this->session->set_flashdata(
		// 		'pesan_gagal',
		// 		$dosbing_ut_tidak." belum ACC Ujian Tesis pada fitur bimbingan"
		// 	);
		// 	redirect('bimbingan','refresh');
		// }


		if (!empty($dosbing_ut_tidak) && !$is_alih_diterima) {
			$this->session->set_flashdata(
				'pesan_gagal',
				$dosbing_ut_tidak." belum ACC Ujian Tesis pada fitur bimbingan"
			);
			redirect('bimbingan','refresh');
		}


		$bimbingan = $this->Mbimbingan->tampil_bimbingan_mhs($id_tesis);
		$ada_yang_acc_ut_naskah = "tidak";
		foreach ($bimbingan as $key => $value) {
			if ($value['status_bimbingan']=='accutnaskah') {
				$ada_yang_acc_ut_naskah = "ya";
			}
		}
		// if ($ada_yang_acc_ut_naskah=="tidak") {
		// 	$this->session->set_flashdata('pesan_gagal', 'Dosen pembimbing belum ACC NaskahUT Anda pada fitur bimbingan');
		// 	redirect('bimbingan','refresh');
		// }
		if ($ada_yang_acc_ut_naskah=="tidak" && !$is_alih_diterima) {
			$this->session->set_flashdata(
				'pesan_gagal',
				'Dosen pembimbing belum ACC NaskahUT Anda pada fitur bimbingan'
			);
			redirect('bimbingan','refresh');
		}


 		//cek apakah sudah mendaftar_ut atau belum
		$cekut = $this->Mut->cek_terdaftar($nim_mhs);

		if (!empty($cekut)) {
			$this->session->set_flashdata('pesan_gagal', 'Anda sudah terdaftar Ujian Tesis');
			redirect('ut','refresh');
		}


		$ch = curl_init();
		$headers = [ 'Authorization: '.$this->config->item("key_api")];
		curl_setopt($ch, CURLOPT_URL, $this->config->item("base_api")."/check_prasyarat");
		curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, array('nim' => $nim_mhs));
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
		$server_output = curl_exec($ch);
		curl_close($ch);
		$data['pesan'] = json_decode($server_output, TRUE);
		if ($data['tesis']['rp_tesis']=="ada") {
			$data['pesan']['RPChecked'] = 1;
		}
		if ($data['tesis']['is_tesis']=="ada") {
			$data['pesan']['ISChecked'] = 1;
		}
		if ($data['tesis']['th_tesis']=="ada") {
			$data['pesan']['THChecked'] = 1;
		}


		if (!isset($data['pesan']['THChecked']) || $data['pesan']['THChecked']!==1) {
			$this->session->set_flashdata('pesan_gagal', 'Tidak bisa daftar Ujian Tesis. Anda belum/tidak sedang ambil KRS Tesis');
			redirect('ut','refresh');
		}

		$this->form_validation->set_rules('id_tesis', 'id_tesis', 'required');

		if ($this->form_validation->run()) {


			$this->session->set_userdata("id_tesis", $this->input->post('id_tesis'));
			$this->session->set_userdata("jenis_ut", $this->input->post('jenis_ut'));

			$this->session->set_flashdata('pesan_sukses', 'Silahkan upload berkas syarat');
			redirect('ut/daftar_berkas');
		} 




		$this->load->view("header");
		$this->load->view("ut_daftar_judul",$data);
		$this->load->view("footer");	

	}
	function daftar_berkas() {
		$mhs = $this->session->userdata('mhs');
		$nim_mhs = $mhs['nim_mhs'];
		// Validasi apakah sudah menyelesaikan catatan shpt ?
		// $cek_shpt = $this->Mshpt->tampil_shpt_mhs($nim_mhs);
		// if (!empty($cek_shpt)) {
		// 	$cek_catatan_shpt = $this->Mshpt->tampil_catatan_shpt_mhs($cek_shpt['id_shpt']);

		// 	if ($cek_catatan_shpt == "gagal") {
		// 		$this->session->set_flashdata("pesan_gagal", "Selesaikan dahulu semua revisi SHPT dari dosen penguji Anda.");
		// 		redirect("shpt");
		// 		return;
		// 	}
		// }		
		
		if (!periode_daftar_seminar()) {
			$this->session->set_flashdata("pesan_gagal", "Tidak waktunya Pendaftaran Seminar");
			redirect("dashboard");
		}
		


		if (!$this->session->userdata("id_tesis")) {
			$this->session->set_flashdata("pesan_gagal","Tidak valid");
			redirect("ut");
		}

		$cekut = $this->Mut->cek_terdaftar($nim_mhs);

		if (!empty($cekut)) {
			$this->session->set_flashdata('pesan_gagal', 'Anda sudah terdaftar Ujian Tesis');
			redirect('ut','refresh');
		}

		$data['tesis'] = $this->Mtesis->ambil_tesis($this->session->userdata("id_tesis"));
		$data['lampiran'] = $this->Mlampiran->tampil_lampiran_ut();




		if ($this->input->post()) 
		{
			$this->Mut->daftar_ut_mhs($this->input->post(), $this->session->userdata("id_tesis"));
			$this->session->set_flashdata('pesan_sukses', 'Pendaftaran ujian tesis berhasil, pantau terus aplikasi ini untuk mendapatkan info ujian tesis Anda diterima atau ditolak serta tanggal pelaksanaanya');
			redirect('ut');
		}

		$this->load->view("header");
		$this->load->view("ut_daftar_berkas",$data);
		$this->load->view("footer");	

	}
