<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Rajaongkir extends CI_Controller
{
	private $api_key;

	public function __construct()
	{
		parent::__construct();
		$this->load->model('m_admin');
		$this->load->model('m_setting');
		$this->load->driver('cache', array('adapter' => 'file'));

		// Set API key with fallback and error handling
		$this->api_key = $this->get_api_key();
	}

	private function get_api_key()
	{
		// Try multiple ways to get API key
		$key = getenv('RAJAONGKIR_API_KEY'); // Try getenv first
		if (!$key) {
			$key = isset($_ENV['RAJAONGKIR_API_KEY']) ? $_ENV['RAJAONGKIR_API_KEY'] : null; // Try $_ENV
		}

		return $key;
	}

	public function provinsi()
	{
		try {
			$curl = curl_init();
			curl_setopt_array($curl, [
				CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/province",
				CURLOPT_SSL_VERIFYHOST => 0,
				CURLOPT_SSL_VERIFYPEER => 0,
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => "",
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 30,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => "GET",
				CURLOPT_HTTPHEADER => [
					"key: " . $this->api_key
				],
			]);

			$response = curl_exec($curl);
			$err = curl_error($curl);
			curl_close($curl);

			if ($err) {
				throw new Exception("cURL Error: " . $err);
			}

			$array_response = json_decode($response, true);

			// Validasi respons API
			if (!isset($array_response['meta']['status']) || $array_response['meta']['status'] !== 'success') {
				throw new Exception("Invalid API response: " . $response);
			}

			$data_provinsi = $array_response['data'] ?? [];

			echo "<option value=''>--Pilih Provinsi--</option>";
			foreach ($data_provinsi as $prov) {
				echo "<option value='" . htmlspecialchars($prov['id']) . "' id_provinsi='" . htmlspecialchars($prov['id']) . "'>" . htmlspecialchars($prov['name']) . "</option>";
			}
		} catch (Exception $e) {
			log_message('error', 'RajaOngkir API Error: ' . $e->getMessage());
			echo "<option value=''>Error loading provinces</option>";
		}
	}

	public function kota()
	{
		$id_provinsi_terpilih = $this->input->post('id_provinsi');

		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/city/" . $id_provinsi_terpilih,
			CURLOPT_SSL_VERIFYHOST => 0,
			CURLOPT_SSL_VERIFYPEER => 0,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "GET",
			CURLOPT_HTTPHEADER => array(
				"key: " . $this->api_key
			),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
			echo "<option value=''>cURL Error: " . $err . "</option>";
			return;
		}

		$array_response = json_decode($response, true);

		if (!isset($array_response['data'])) {
			echo "<option value=''>Data kota tidak ditemukan</option>";
			return;
		}

		$data_kota = $array_response['data'];
		echo "<option value=''>--Pilih Kota--</option>";
		foreach ($data_kota as $value) {
			echo "<option value='" . $value['name'] . "' id_kota='" . $value['id'] . "'>" . $value['name'] . "</option>";
		}
	}

	public function district()
	{
		$id_kota_terpilih = $this->input->post('id_kota');

		$curl = curl_init();
		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/destination/district/" . $id_kota_terpilih,
			CURLOPT_SSL_VERIFYHOST => 0,
			CURLOPT_SSL_VERIFYPEER => 0,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "GET",
			CURLOPT_HTTPHEADER => array(
				"key: " . $this->api_key
			),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
			echo "<option value=''>cURL Error: " . $err . "</option>";
			return;
		}

		$array_response = json_decode($response, true);

		if (!isset($array_response['data'])) {
			echo "<option value=''>Data kecamatan tidak ditemukan</option>";
			return;
		}

		$data_district = $array_response['data'];
		echo "<option value=''>--Pilih Kecamatan--</option>";
		foreach ($data_district as $value) {
			echo "<option value='" . $value['name'] . "' id_district='" . $value['id'] . "'>" . $value['name'] . "</option>";
		}
	}


	public function expedisi()
	{
		// List of courier codes and names as requested
		$courier_list = [
			['code' => 'jne',      'name' => 'JNE (Jalur Nugraha Ekakurir)'],
			['code' => 'sicepat',  'name' => 'SiCepat Express'],
			['code' => 'ide',      'name' => 'ID Express'],
			['code' => 'sap',      'name' => 'SAP Express'],
			['code' => 'jnt',      'name' => 'J&T Express'],
			['code' => 'ninja',    'name' => 'Ninja Xpress'],
			['code' => 'tiki',     'name' => 'TIKI (Titipan Kilat)'],
			['code' => 'lion',     'name' => 'Lion Parcel'],
			['code' => 'anteraja', 'name' => 'AnterAja'],
			['code' => 'pos',      'name' => 'POS Indonesia'],
			['code' => 'ncs',      'name' => 'Nusantara Card Semesta (NCS)'],
			['code' => 'rex',      'name' => 'REX Express'],
			['code' => 'rpx',      'name' => 'RPX'],
			['code' => 'sentral',  'name' => 'Sentral Cargo'],
			['code' => 'star',     'name' => 'Star Cargo'],
			['code' => 'wahana',   'name' => 'Wahana Prestasi Logistik'],
			['code' => 'dse',      'name' => 'DSE Express']
		];

		echo '<option value="">--Pilih Expedisi--</option>';
		foreach ($courier_list as $courier) {
			echo '<option value="' . $courier['code'] . '">' . $courier['name'] . '</option>';
		}
	}

	public function paket()
	{
		// Get the shop's location from settings
		$setting = $this->m_setting->get_setting();
		$id_district_asal = 1391; // Default district ID

		// Try to get district from settings
		if (isset($setting->lokasi_district)) {
			$id_district_asal = $setting->lokasi_district;
		} else {
			$admin_setting = $this->m_admin->data_setting();
			if (isset($admin_setting->lokasi)) {
				$id_district_asal = $admin_setting->lokasi;
			}
		}

		$expedisi = $this->input->post('expedisi');
		$id_district = $this->input->post('id_district_tujuan');

		// Debug information to console
		error_log("Origin District: " . $id_district_asal);
		error_log("Destination District: " . $id_district);
		error_log("Expedisi: " . $expedisi);

		$berat = $this->input->post('berat');

		// Ensure minimum weight (RajaOngkir requires at least 1 gram)
		if ($berat < 1 || empty($berat)) {
			$berat = 1;
		}

		// Validate required parameters
		if (empty($expedisi) || empty($id_district)) {
			echo "<option value=''>Missing parameters</option>";
			return;
		}

		// List of all available couriers for the new API
		$all_couriers = ['jne', 'sicepat', 'ide', 'sap', 'jnt', 'ninja', 'tiki', 'lion', 'anteraja', 'pos', 'ncs', 'rex', 'rpx', 'sentral', 'star', 'wahana', 'dse'];

		// If specific expedisi is selected, use only that courier, otherwise use all
		$courier_string = in_array($expedisi, $all_couriers) ? $expedisi : implode(':', $all_couriers);

		$curl = curl_init();

		curl_setopt_array($curl, array(
			CURLOPT_URL => "https://rajaongkir.komerce.id/api/v1/calculate/district/domestic-cost",
			CURLOPT_SSL_VERIFYHOST => 0,
			CURLOPT_SSL_VERIFYPEER => 0,
			CURLOPT_RETURNTRANSFER => true,
			CURLOPT_ENCODING => "",
			CURLOPT_MAXREDIRS => 10,
			CURLOPT_TIMEOUT => 30,
			CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
			CURLOPT_CUSTOMREQUEST => "POST",
			CURLOPT_POSTFIELDS => "origin=" . $id_district_asal . "&destination=" . $id_district . "&weight=" . $berat . "&courier=" . $courier_string . "&price=lowest",
			CURLOPT_HTTPHEADER => array(
				"content-type: application/x-www-form-urlencoded",
				"key: " . $this->api_key
			),
		));

		$response = curl_exec($curl);
		$err = curl_error($curl);

		curl_close($curl);

		if ($err) {
			echo "cURL Error #:" . $err;
		} else {
			$array_response = json_decode($response, true);

			// Check if the API response is valid and contains the expected data
			if (isset($array_response['meta']['status']) && $array_response['meta']['status'] === 'success' && isset($array_response['data']) && is_array($array_response['data'])) {
				echo "<option value=''>--Pilih Paket--</option>";

				foreach ($array_response['data'] as $service_data) {
					// Filter by selected expedisi if specified
					if ($expedisi && isset($service_data['code']) && $service_data['code'] !== $expedisi) {
						continue;
					}

					// Format the estimated delivery time
					$etd = isset($service_data['etd']) && !empty($service_data['etd']) ?
						$service_data['etd'] :
						'(Tidak Diketahui)';

					// Build service name with courier and service info
					$service_name = $service_data['name'] . ' - ' . $service_data['service'];
					if (!empty($service_data['description'])) {
						$service_name .= ' (' . $service_data['description'] . ')';
					}

					$cost = isset($service_data['cost']) ? $service_data['cost'] : 0;

					echo "<option 
						value='" . $service_data['service'] . "' 
						data-ongkir='" . $cost . "' 
						data-estimasi='" . $etd . "' 
						data-paket='" . $service_data['service'] . "' 
						data-courier='" . $service_data['code'] . "'>";
					echo $service_name . " | Rp. " . number_format($cost, 0, ',', '.') . " | " . $etd;
					echo "</option>";
				}
			} else {
				echo "<option value=''>Layanan tidak tersedia</option>";
				// Debug response
				error_log("RajaOngkir API Response: " . print_r($array_response, true));
			}
		}
	}
}
