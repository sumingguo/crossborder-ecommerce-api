<?php
// +----------------------------------------------------------------------
// | ShopXO 国内领先企业级B2C免费开源电商系统
// +----------------------------------------------------------------------
// | Copyright (c) 2011~2099 http://shopxo.net All rights reserved.
// +----------------------------------------------------------------------
// | Licensed ( https://opensource.org/licenses/mit-license.php )
// +----------------------------------------------------------------------
// | Author: Devil
// +----------------------------------------------------------------------

/**
 * 模块语言包-中文
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  0.0.1
 * @datetime 2016-12-01T21:51:08+0800
 */
return [
	'niboer'				=>[
		'welcome_join'	=> ' - Selamat datang bergabung',
		'welcome_message'	=> 'Selamat datang bergabung dengan kami! Terima kasih atas pendaftaran Anda.',
	],

	// 首页
	'index'                 => [
		// 页面公共
		'page_common'           => [
			'order_transaction_amount_name'     => 'Jumlah transaksi pesanan',
			'order_trading_trend_name'          => 'Perdagangan pesanan',
			'goods_hot_name'                    => 'Produk terlaris',
			'goods_hot_tips'                    => 'Hanya menampilkan 13 produk teratas',
			'payment_name'                      => 'Metode pembayaran',
			'order_region_name'                 => 'Distribusi regional pesanan',
			'order_region_tips'                 => 'Hanya menampilkan 10 data',
			'new_user_name'                     => 'Pengguna baru',
			'buy_user_name'                     => 'Pengguna pembeli',
			'upgrade_check_loading_tips'        => 'Sedang mengambil konten terbaru, mohon tunggu...',
			'upgrade_version_name'              => 'Versi pembaruan：',
			'upgrade_date_name'                 => 'Tanggal pembaruan：',
		],
		// 页面基础
		'base_update_system_title'              => 'Pembaruan sistem',
		'base_update_button_title'              => 'Perbarui sekarang',
		'base_item_base_stats_title'            => 'Statistik toko',
		'base_item_base_stats_tips'             => 'Filter waktu hanya berlaku untuk total',
		'base_item_user_title'                  => 'Total pengguna',
		'base_item_order_number_title'          => 'Total pesanan',
		'base_item_order_complete_number_title' => 'Total transaksi',
		'base_item_order_complete_title'        => 'Total pesanan',
		'base_item_last_month_title'            => 'Bulan lalu',
		'base_item_same_month_title'            => 'Bulan ini',
		'base_item_yesterday_title'             => 'Kemarin',
		'base_item_today_title'                 => 'Hari ini',
		'base_item_order_profit_title'          => 'Jumlah transaksi pesanan',
		'base_item_order_trading_title'         => 'Perdagangan pesanan',
		'base_item_order_tips'                  => 'Semua pesanan',
		'base_item_hot_sales_goods_title'       => 'Produk terlaris',
		'base_item_hot_sales_goods_tips'        => 'Tidak termasuk pesanan yang dibatalkan atau ditutup',
		'base_item_payment_type_title'          => 'Metode pembayaran',
		'base_item_map_whole_country_title'     => 'Distribusi regional pesanan',
		'base_item_map_whole_country_tips'      => 'Tidak termasuk pesanan yang dibatalkan atau ditutup, dimensi default (provinsi)',
		'base_item_map_whole_country_province'  => 'Provinsi',
		'base_item_map_whole_country_city'      => 'Kota',
		'base_item_map_whole_country_county'    => 'Kecamatan/Kabupaten',
		'base_item_new_user_title'              => 'Pengguna baru',
		'base_item_buy_user_title'              => 'Pengguna pembeli',
		'system_info_title'                     => 'Informasi sistem',
		'system_ver_title'                      => 'Versi perangkat lunak',
		'system_os_ver_title'                   => 'Sistem operasi',
		'system_php_ver_title'                  => 'Versi PHP',
		'system_mysql_ver_title'                => 'Versi MySQL',
		'system_server_ver_title'               => 'Informasi server',
		'system_host_title'                     => 'Domain saat ini',
		'development_team_title'                => 'Tim pengembang',
		'development_team_website_title'        => 'Website perusahaan',
		'development_team_website_value'        => 'Shanghai Zongzhige Technology Co., Ltd.',
		'development_team_support_title'        => 'Dukungan teknis',
		'development_team_support_value'        => 'Penyedia sistem e-commerce tingkat enterprise ShopXO',
		'development_team_ask_title'            => 'Diskusi dan pertanyaan',
		'development_team_ask_value'            => 'Diskusi dan pertanyaan ShopXO',
		'development_team_agreement_title'      => 'Protokol open source',
		'development_team_agreement_value'      => 'Lihat protokol open source',
		'development_team_update_log_title'     => 'Log pembaruan',
		'development_team_update_log_value'     => 'Lihat log pembaruan',
		'development_team_members_title'        => 'Anggota R&D',
		'development_team_members_value'        => [
			['name' => '龚哥哥', 'url' => 'http://gong.gg/']
		],
	],

	// 用户
	'user'                  => [
		'base_nav_title'                        => 'Pengguna',
		// 动态表格
		'form_table'                            => [
			'id'                    => 'ID Pengguna',
			'number_code'           => 'Kode anggota',
			'system_type'           => 'Jenis sistem',
			'platform'              => 'Platform',
			'avatar'                => 'Avatar',
			'username'              => 'Nama pengguna',
			'nickname'              => 'Nama panggilan',
			'mobile'                => 'Ponsel',
			'email'                 => 'Email',
			'gender_name'           => 'Jenis kelamin',
			'status_name'           => 'Status',
			'province'              => 'Provinsi',
			'city'                  => 'Kota',
			'county'                => 'Kecamatan/Kabupaten',
			'address'               => 'Alamat lengkap',
			'birthday'              => 'Tanggal lahir',
			'integral'              => 'Poin tersedia',
			'locking_integral'      => 'Poin terkunci',
			'referrer'              => 'Pengguna pengundang',
			'referrer_placeholder'  => 'Masukkan nama pengguna/nama panggilan/ponsel/email pengundang',
			'add_time'              => 'Waktu pendaftaran',
			'upd_time'              => 'Waktu pembaruan',
		],
	],

	// 用户地址
	'useraddress'      => [
		'base_nav_title'                        => 'Alamat pengguna',
		// 详情
		'detail_user_address_idcard_name'       => 'Nama',
		'detail_user_address_idcard_number'     => 'Nomor',
		'detail_user_address_idcard_pic'        => 'Foto',
		// 动态表格
		'form_table'                            => [
			'user'              => 'Informasi pengguna',
			'user_placeholder'  => 'Masukkan nama pengguna/nama panggilan/ponsel/email',
			'alias'             => 'Alias',
			'name'              => 'Kontak',
			'tel'               => 'Nomor telepon',
			'province_name'     => 'Provinsi',
			'city_name'         => 'Kota',
			'county_name'       => 'Kecamatan/Kabupaten',
			'address'           => 'Alamat lengkap',
			'position'          => 'Koordinat',
			'idcard_info'       => 'Informasi KTP',
			'is_default'        => 'Default',
			'add_time'          => 'Waktu dibuat',
			'upd_time'          => 'Waktu pembaruan',
		],
	],

	// 站点设置
	'site'                  => [
		// 页面公共
		'page_common'           => [
			'remove_confirm_tips'               => 'Akan efektif setelah dihapus dan disimpan, yakin ingin melanjutkan?',
			'address_no_data'                   => 'Data alamat kosong',
			'address_not_exist'                 => 'Alamat tidak ada',
			'address_logo_message'              => 'Silakan upload gambar logo',
		],
		// 主导航
		'base_nav_list'                       => [
			['name' => 'Konfigurasi dasar', 'type' => 'base'],
			['name' => 'Pengaturan website', 'type' => 'siteset'],
			['name' => 'Jenis situs', 'type' => 'sitetype'],
			['name' => 'Registrasi pengguna', 'type' => 'register'],
			['name' => 'Login pengguna', 'type' => 'login'],
			['name' => 'Lupa password', 'type' => 'forgetpwd'],
			['name' => 'Kode verifikasi', 'type' => 'verify'],
			['name' => 'Layanan purna jual pesanan', 'type' => 'orderaftersale'],
			['name' => 'Lampiran', 'type' => 'attachment'],
			['name' => 'Cache', 'type' => 'cache'],
			['name' => 'Ekstensi', 'type' => 'extends'],
		],
		// 网站设置导航
		'siteset_nav_list'                      => [
			['name' => 'Beranda', 'type' => 'index'],
			['name' => 'Produk', 'type' => 'goods'],
			['name' => 'Pencarian', 'type' => 'search'],
			['name' => 'Pesanan', 'type' => 'order'],
			['name' => 'Ekstensi', 'type' => 'extends'],
		],
		// 页面基础
		'base_item_site_status_title'           => 'Status situs',
		'base_item_site_domain_title'           => 'Alamat domain situs',
		'base_item_site_filing_title'           => 'Informasi perizinan',
		'base_item_site_other_title'            => 'Lainnya',
		'base_item_session_cache_title'         => 'Konfigurasi cache Session',
		'base_item_data_cache_title'            => 'Konfigurasi cache data',
		'base_item_redis_cache_title'           => 'Konfigurasi cache redis',
		'base_item_crontab_config_title'        => 'Konfigurasi skrip terjadwal',
		'base_item_regex_config_title'          => 'Konfigurasi regex',
		'base_item_quick_nav_title'             => 'Navigasi cepat',
		'base_item_user_base_title'             => 'Dasar pengguna',
		'base_item_user_address_title'          => 'Alamat pengguna',
		'base_item_multilingual_title'          => 'Multibahasa',
		'base_item_site_auto_mode_title'        => 'Mode otomatis',
		'base_item_site_manual_mode_title'      => 'Mode manual',
		'base_item_default_payment_title'       => 'Metode pembayaran default',
		'base_item_display_type_title'          => 'Tipe tampilan',
		'base_item_self_extraction_title'       => 'Titik pengambilan sendiri',
		'base_item_fictitious_title'            => 'Penjualan virtual',
		'choice_upload_logo_title'              => 'Pilih logo',
		'add_goods_title'                       => 'Tambah produk',
		'add_self_extractio_address_title'      => 'Tambah alamat',
		'site_domain_tips_list'                 => [
			'1. Jika domain situs tidak diatur, maka akan menggunakan alamat domain situs saat ini[ '.__MY_DOMAIN__.' ]',
			'2. Jika alamat lampiran dan statis tidak diatur, maka akan menggunakan alamat domain statis situs saat ini[ '.__MY_PUBLIC_URL__.' ]',
			'3. Jika server tidak mengatur public sebagai direktori root, maka konfigurasi di sini【Domain CDN lampiran, Domain CDN file statis css/js】perlu menambahkan public di belakang, seperti：'.__MY_PUBLIC_URL__.'public/',
			'4. Saat menjalankan proyek dalam mode command line, alamat area ini harus dikonfigurasi, jika tidak beberapa alamat dalam proyek akan kehilangan informasi domain',
			'5. Jangan sembarangan mengkonfigurasi, alamat yang salah akan menyebabkan website tidak dapat diakses (konfigurasi alamat dimulai dengan http), jika situs sendiri sudah dikonfigurasi https maka dimulai dengan https',
		],
		'site_cache_tips_list'                  => [
			'1. Default menggunakan cache file, untuk menggunakan cache Redis PHP perlu menginstal ekstensi Redis terlebih dahulu',
			'2. Pastikan stabilitas layanan Redis (Setelah Session menggunakan cache, ketidakstabilan layanan dapat menyebabkan tidak bisa login ke backend)',
			'3. Jika terjadi pengecualian layanan Redis dan tidak bisa login ke admin backend, modifikasi file konfigurasi[ config ]direktori[ session.php,cache.php ]file',
		],
		'goods_tips_list'                       => [
			'1. Web end default menampilkan 3 level, minimum 1 level, maksimum 3 level(jika diatur 0 level maka default 3 level)',
			'2. Mobile end default menampilkan 0 level(mode daftar produk), minimum 0 level, maksimum 3 level(1~3 adalah mode tampilan kategori)',
			'3. Level yang berbeda, gaya halaman kategori frontend juga akan berbeda',
		],
		'goods_auto_mode_max_count_tips_list'   => [
			'1. Konfigurasi maksimum berapa produk yang ditampilkan di setiap lantai',
			'2. Tidak disarankan mengubah jumlah terlalu besar, akan menyebabkan area kosong di sisi kiri PC terlalu besar',
		],
		'goods_auto_mode_order_by_tips_list'    => [
			'Komprehensif adalah：Popularitas->Penjualan->Terbaru melakukan pengurutan menurun(desc)',
		],
		'goods_manual_mode_max_tips_list'       => [
			'1. Dapat mengklik judul produk untuk drag dan drop sorting, ditampilkan sesuai urutan',
			'2. Tidak disarankan menambahkan terlalu banyak produk, akan menyebabkan area kosong di sisi kiri PC terlalu besar',
		],
		'user_unique_system_type_model_tips_list'=> [
			'1. Default menggunakan【Nama pengguna, Ponsel, Email】sebagai identitas unik pengguna',
			'2. Jika diaktifkan maka akan menambahkan【Identitas sistem】secara paralel sebagai identitas unik pengguna',
		],
		'extends_crontab_tips'                  => 'Disarankan menambahkan alamat skrip ke tugas terjadwal linux untuk permintaan berkala (hasil sucs:0, fail:0 setelah titik dua adalah jumlah data yang diproses, sucs berhasil, fail gagal)',
		'left_images_random_tips'               => 'Gambar sisi kiri maksimal dapat upload 3 gambar, setiap kali menampilkan salah satu secara acak',
		'background_color_tips'                 => 'Dapat menyesuaikan gambar latar belakang, default abu-abu bawah',
		'site_setup_layout_tips'                => 'Mode drag drop perlu masuk ke halaman desain beranda sendiri, silakan simpan konfigurasi yang dipilih terlebih dahulu kemudian',
		'site_setup_layout_button_name'         => 'Halaman desain',
		'site_setup_goods_category_tips'        => 'Jika perlu lebih banyak tampilan lantai, silakan pergi ke / Manajemen Produk->Kategori Produk, atur rekomendasi beranda kategori level pertama',
		'site_setup_goods_category_no_data_tips'=> 'Tidak ada data, silakan pergi ke / Manajemen Produk->Kategori Produk, atur rekomendasi beranda kategori level pertama',
		'site_setup_order_default_payment_tips' => 'Dapat mengatur metode pembayaran default yang sesuai dengan platform berbeda, silakan instal plugin pembayaran terlebih dahulu di[ Manajemen Website -> Metode Pembayaran ]aktifkan dan buka untuk pengguna',
		'site_setup_choice_payment_message'     => 'Silakan pilih metode pembayaran default {:name}',
		'sitetype_top_tips_list'                => [
			'1. Kurir, proses e-commerce konvensional, pengguna memilih alamat pengiriman, pesan dan bayar -> merchant kirim -> konfirmasi terima -> pesanan selesai',
			'2. Tipe tampilan, hanya menampilkan produk, dapat melakukan konsultasi (tidak bisa pesan)',
			'3. Titik pengambilan sendiri, saat pesan pilih alamat pengambilan barang, pengguna pesan dan bayar -> konfirmasi ambil barang -> pesanan selesai',
			'4. Penjualan virtual, proses e-commerce konvensional, pengguna pesan dan bayar -> kirim otomatis -> konfirmasi ambil barang -> pesanan selesai',
		],
		// 添加自提地址表单
		'form_take_address_title'                  => 'Alamat pengambilan sendiri',
		'form_take_address_logo'                   => 'LOGO',
		'form_take_address_logo_tips'              => 'Disarankan 300*300px',
		'form_take_address_alias'                  => 'Alias',
		'form_take_address_alias_message'          => 'Format alias maksimal 16 karakter',
		'form_take_address_name'                   => 'Kontak',
		'form_take_address_name_message'           => 'Format kontak antara 2~16 karakter',
		'form_take_address_tel'                    => 'Nomor telepon',
		'form_take_address_tel_message'            => 'Silakan isi nomor telepon',
		'form_take_address_address'                => 'Alamat lengkap',
		'form_take_address_address_message'        => 'Format alamat lengkap antara 1~80 karakter',
		// 域名绑定语言
		'form_domain_multilingual_domain_name'     => 'Domain',
		'form_domain_multilingual_domain_message'  => 'Silakan isi domain',
		'form_domain_multilingual_select_message'  => 'Silakan pilih bahasa yang sesuai domain',
		'form_domain_multilingual_add_title'       => 'Tambah domain',
	],

	// 后台配置信息
	'config'                => [
		'admin_login_title'                     => 'Login backend',
		'admin_login_info_bg_images_list_tips'  => [
			'1. Gambar latar belakang terletak di direktori[ public/static/admin/default/images/login ]',
			'2. Aturan penamaan gambar latar belakang(1~50), seperti 1.png',
		],
		'map_type_tips'                         => 'Karena standar peta setiap penyedia berbeda, jangan sembarangan mengganti peta, akan menyebabkan koordinat peta tidak akurat.',
		'apply_map_baidu_name'                  => 'Silakan ajukan ke platform terbuka peta Baidu',
		'apply_map_amap_name'                   => 'Silakan ajukan ke platform terbuka peta Amap',
		'apply_map_tencent_name'                => 'Silakan ajukan ke platform terbuka peta Tencent',
		'apply_map_tianditu_name'               => 'Silakan ajukan ke platform terbuka peta Tianditu',
		'cookie_domain_list_tips'               => [
			'1. Default kosong, maka hanya berlaku untuk domain akses saat ini',
			'2. Jika perlu subdomain juga berbagi cookie maka isi domain tingkat atas, seperti：baidu.com',
		],
	],

	// 品牌
	'brand'                 => [
		'base_nav_title'                        => 'Merek',
		// 动态表格
		'form_table'                            => [
			'name'                 => 'Nama',
			'describe'             => 'Deskripsi',
			'logo'                 => 'LOGO',
			'url'                  => 'Alamat website resmi',
			'brand_category_text'  => 'Kategori merek',
			'is_enable'            => 'Aktifkan',
			'sort'                 => 'Urutan',
			'add_time'             => 'Waktu dibuat',
			'upd_time'             => 'Waktu pembaruan',
		],
	],

	// 品牌分类
	'brandcategory'         => [
		'base_nav_title'                        => 'Kategori Merek',
	],

	// 文章
	'article'               => [
		'base_nav_title'                        => 'Artikel',
		'detail_content_title'                  => 'Konten Detail',
		'detail_images_title'                   => 'Gambar Detail',
		// 动态表格
		'form_table'                            => [
			'id'                     => 'ID Artikel',
			'cover'                  => 'Sampul',
			'info'                   => 'Judul',
			'describe'               => 'Deskripsi',
			'article_category_name'  => 'Kategori',
			'is_enable'              => 'Apakah Diaktifkan',
			'is_home_recommended'    => 'Rekomendasi Beranda',
			'jump_url'               => 'Alamat url lompat',
			'images_count'           => 'Jumlah Gambar',
			'access_count'           => 'Jumlah Akses',
			'add_time'               => 'Waktu Dibuat',
			'upd_time'               => 'Waktu Diperbarui',
		],
	],

	// 文章分类
	'articlecategory'       => [
		'base_nav_title'                        => 'Kategori Artikel',
	],

	// 自定义页面
	'customview'            => [
		'base_nav_title'                        => 'Halaman Kustom',
		'detail_content_title'                  => 'Konten Detail',
		'detail_images_title'                   => 'Gambar Detail',
		'save_view_tips'                        => 'Silakan simpan terlebih dahulu sebelum melihat efek pratinjau',
		// 动态表格
		'form_table'                            => [
			'info'            => 'Judul',
			'is_enable'       => 'Apakah Diaktifkan',
			'is_header'       => 'Apakah Header',
			'is_footer'       => 'Apakah Footer',
			'is_full_screen'  => 'Apakah Layar Penuh',
			'images_count'    => 'Jumlah Gambar',
			'access_count'    => 'Jumlah Akses',
			'add_time'        => 'Waktu Dibuat',
			'upd_time'        => 'Waktu Diperbarui',
		],
	],

	// 页面设计
	'design'                => [
		'nav_store_design_name'                 => 'Unduh Lebih Banyak Template Desain',
		'upload_list_tips'                      => [
			'1. Pilih paket zip desain halaman yang telah diunduh',
			'2. Impor akan otomatis menambahkan satu data baru',
		],
		'operate_sync_tips'                     => 'Sinkronisasi data ke visualisasi drag beranda, setelah itu modifikasi data tidak akan terpengaruh, tetapi jangan hapus lampiran terkait',
		// 动态表格
		'form_table'                            => [
			'id'                => 'ID Data',
			'info'              => 'Informasi Dasar',
			'info_placeholder'  => 'Silakan masukkan nama',
			'access_count'      => 'Jumlah Akses',
			'is_enable'         => 'Apakah Diaktifkan',
			'is_header'         => 'Apakah Ada Header',
			'is_footer'         => 'Apakah Ada Footer',
			'seo_title'         => 'Judul SEO',
			'seo_keywords'      => 'Kata Kunci SEO',
			'seo_desc'          => 'Deskripsi SEO',
			'add_time'          => 'Waktu Dibuat',
			'upd_time'          => 'Waktu Diperbarui',
		],
	],

	// 仓库管理
	'warehouse'             => [
		'base_nav_title'                        => 'Gudang',
		'top_tips_list'                         => [
			'1. Semakin besar nilai bobot mewakili bobot semakin tinggi, pemotongan stok dilakukan berurutan sesuai bobot)',
			'2. Gudang hanya soft delete, setelah dihapus tidak dapat digunakan, hanya data yang disimpan di database) dapat menghapus data produk terkait sendiri',
			'3. Gudang dinonaktifkan dan dihapus, stok produk terkait akan segera dibebaskan',
		],
		// 动态表格
		'form_table'                            => [
			'info'           => 'Nama/Alias',
			'level'          => 'Bobot',
			'is_enable'      => 'Apakah Diaktifkan',
			'contacts_name'  => 'Kontak Person',
			'contacts_tel'   => 'Nomor Telepon Kontak',
			'province_name'  => 'Provinsi',
			'city_name'      => 'Kota',
			'county_name'    => 'Kabupaten/Kecamatan',
			'address'        => 'Alamat Detail',
			'position'       => 'Koordinat',
			'add_time'       => 'Waktu Dibuat',
			'upd_time'       => 'Waktu Diperbarui',
		],
	],

	// 仓库商品
	'warehousegoods'        => [
		// 页面公共
		'page_common'           => [
			'warehouse_choice_tips'             => 'Silakan pilih gudang',
		],
		// 基础
		'add_goods_title'                       => 'Penambahan Produk',
		'no_spec_data_tips'                     => 'Tidak ada data spesifikasi',
		'batch_setup_inventory_placeholder'     => 'Nilai pengaturan batch',
		'base_spec_inventory_title'             => 'Stok Spesifikasi',
		// 动态表格
		'form_table'                            => [
			'goods'              => 'Informasi Dasar',
			'goods_placeholder'  => 'Silakan masukkan nama produk/model',
			'warehouse_name'     => 'Gudang',
			'is_enable'          => 'Apakah Diaktifkan',
			'inventory'          => 'Total Stok',
			'spec_inventory'     => 'Stok Spesifikasi',
			'add_time'           => 'Waktu Dibuat',
			'upd_time'           => 'Waktu Diperbarui',
		],
	],

	// 管理员
	'admin'                 => [
		'admin_no_data_tips'                    => 'Informasi administrator tidak ada',
		// 列表
		'top_tips_list'                         => [
			'1. Akun admin secara default memiliki semua hak akses, tidak dapat diubah.',
			'2. Akun admin tidak dapat diubah, tetapi dapat dimodifikasi di tabel data ( '.MyConfig('database.connections.mysql.prefix').'admin ) field username',
		],
		'base_nav_title'                        => 'Administrator',
		// 登录
		'login_type_username_title'             => 'Akun Kata Sandi',
		'login_type_mobile_title'               => 'Kode Verifikasi HP',
		'login_type_email_title'                => 'Kode Verifikasi Email',
		'login_close_tips'                      => 'Login sementara ditutup',
		'login_welcome_title'                   => 'Selamat Datang Login',
		// 忘记密码
		'form_forget_password_name'             => 'Lupa Kata Sandi?',
		'form_forget_password_tips'             => 'Silakan hubungi administrator untuk mereset kata sandi',
		// 动态表格
		'form_table'                            => [
			'username'              => 'Administrator',
			'status'                => 'Status',
			'gender'                => 'Jenis Kelamin',
			'mobile'                => 'HP',
			'email'                 => 'Email',
			'role_name'             => 'Grup Peran',
			'login_total'           => 'Jumlah Login',
			'login_time'            => 'Waktu Login Terakhir',
			'add_time'              => 'Waktu Dibuat',
			'upd_time'              => 'Waktu Diperbarui',
		],
	],

	// 协议
	'agreement'             => [
		// 基础导航
		'base_nav_list'                         => [
			['name' => 'Perjanjian Pendaftaran Pengguna', 'type' => 'register'],
			['name' => 'Kebijakan Privasi Pengguna', 'type' => 'privacy'],
			['name' => 'Perjanjian Pembatalan Akun', 'type' => 'logout']
		],
		'top_tips'          => 'Alamat akses perjanjian frontend dengan menambahkan parameter is_content=1 akan hanya menampilkan konten perjanjian murni',
		'view_detail_name'                      => 'Lihat Detail',
	],

	// 手机配置
	'appconfig'             => [
		// 基础导航
		'base_nav_list'                         => [
			['name' => 'Konfigurasi Dasar', 'type' => 'index'],
			['name' => 'APP/Mini Program', 'type' => 'app'],
		],
		'user_base_popup_title'                 => 'Pop-up Informasi Dasar Pengguna',
		'user_onekey_bind_mobile_tips_list'     => [
			'1. Mendapatkan akun platform mini program saat ini atau nomor HP perangkat ini untuk login binding satu klik, saat ini hanya mendukung [WeChat Mini Program, Baidu Mini Program, Toutiao Mini Program]',
			'2. Bergantung pada pembukaan "Binding HP Wajib" yang efektif',
			'3. Beberapa platform mini program mungkin perlu mengajukan izin, silakan ajukan sesuai persyaratan platform mini program kemudian buka yang sesuai',
		],
		'user_address_platform_import_tips_list'=> [
			'1. Mendapatkan alamat pengiriman akun app platform mini program saat ini, saat ini hanya mendukung [Mini Program]',
			'2. Setelah konfirmasi impor langsung ditambahkan sebagai alamat pengiriman pengguna sistem',
			'3. Beberapa platform mini program mungkin perlu mengajukan izin, silakan ajukan sesuai persyaratan platform mini program kemudian buka yang sesuai',
		],
		'user_base_popup_top_tips_list'         => [
			'1. Saat ini hanya platform WeChat Mini Program setelah login otomatis otorisasi tidak memiliki informasi nickname dan avatar pengguna',
		],
	],

	// 小程序管理
	'appmini'               => [
		// 基础导航
		'base_nav_list'                         => [
			['name' => 'Tema Saat Ini', 'type' => 'index'],
			['name' => 'Instalasi Tema', 'type' => 'upload'],
			['name' => 'Unduh Paket Source Code', 'type' => 'package'],
		],
		'nav_store_theme_name'                  => 'Unduh Lebih Banyak Tema',
		'nav_theme_download_name'               => 'Lihat Tutorial Packaging Mini Program',
		'nav_theme_download_tips'               => 'Tema mobile dikembangkan dengan uniapp (mendukung multi-platform mini program, H5, APP)',
		'form_alipay_extend_title'              => 'Konfigurasi Customer Service',
		'form_alipay_extend_tips'               => 'PS: Jika [APP/Mini Program] dibuka (buka customer service online), maka konfigurasi berikut wajib diisi [Kode Perusahaan] dan [Kode Window Chat]',
		'form_theme_upload_tips'                => 'Upload paket instalasi dalam format kompresi zip',
		'list_no_data_tips'                     => 'Tidak ada paket tema terkait',
		'list_author_title'                     => 'Penulis',
		'list_version_title'                    => 'Versi Kompatibel',
		'package_generate_tips'                 => 'Waktu pembuatan cukup lama, jangan tutup jendela browser!',
		// 动态表格
		'form_table'                            => [
			'name'  => 'Nama Paket',
			'size'  => 'Ukuran',
			'url'   => 'Alamat Unduh',
			'time'  => 'Waktu Dibuat',
		],
	],

	// 短信设置
	'sms'                   => [
		// 基础导航
		'base_nav_list'                         => [
			['name' => 'Pengaturan SMS', 'type' => 'index'],
			['name' => 'Template Pesan', 'type' => 'message'],
		],
		'top_tips'                              => 'Alamat manajemen SMS Alibaba Cloud',
		'top_to_aliyun_tips'                    => 'Klik untuk membeli SMS Alibaba Cloud',
		'base_item_admin_title'                 => 'Backend',
		'base_item_index_title'                 => 'Frontend',
	],

	// 邮箱设置
	'email'                 => [
		// 基础导航
		'base_nav_list'                         => [
			['name' => 'Pengaturan Email', 'type' => 'index'],
			['name' => 'Template Pesan', 'type' => 'message'],
		],
		'top_tips'                              => 'Karena terdapat beberapa perbedaan pada platform email yang berbeda, konfigurasi juga berbeda, secara spesifik mengikuti tutorial konfigurasi platform email',
		// 基础
		'test_title'                            => 'Tes',
		'test_content'                          => 'Konfigurasi Email - Konten Tes Pengiriman',
		'base_item_admin_title'                 => 'Backend',
		'base_item_index_title'                 => 'Frontend',
		// 表单
		'form_item_test'                        => 'Alamat email penerima tes',
		'form_item_test_tips'                   => 'Silakan simpan konfigurasi terlebih dahulu, kemudian lakukan tes',
		'form_item_test_button_title'           => 'Tes',
	],

	// seo设置
	'seo'                   => [
		'top_tips'                              => 'Berdasarkan lingkungan server [Nginx, Apache, IIS] yang berbeda mengkonfigurasi aturan pseudo-static yang sesuai',
	],

	// 商品
	'goods'                 => [
		// 公共页面
		'form_item_is_home_recommend' => 'Apakah membuka rekomendasi beranda',
		'form_item_home_recommend_image' => 'Gambar rekomendasi beranda',
		'form_item_home_recommend_image_tips' => 'Digunakan untuk gambar produk yang ditampilkan di rekomendasi beranda, ukuran yang disarankan: 800x600 piksel',
		'form_item_home_recommend_content' => 'Konten rekomendasi beranda',
		'form_item_home_recommend_content_message' => 'Silakan masukkan konten rekomendasi beranda',

		'base_nav_title'                        => 'Produk',
		'additional_rich_text'                  => 'Konten Rich Text Tambahan',
		'product_extended_content'              => 'Silakan masukkan konten perluasan produk',

		'goods_nav_list'                        => [
			'base'            => ['name' => 'Informasi Dasar', 'type'=>'base'],
			'spec'            => ['name' => 'Spesifikasi Produk', 'type'=>'spec'],
			'spec_images'     => ['name' => 'Gambar Spesifikasi', 'type'=>'spec_images'],
			'parameters'      => ['name' => 'Parameter Produk', 'type'=>'parameters'],
			'photo'           => ['name' => 'Album Produk', 'type'=>'photo'],
			'video'           => ['name' => 'Video Produk', 'type'=>'video'],
			'app'             => ['name' => 'Detail HP', 'type'=>'app'],
			'web'             => ['name' => 'Detail Komputer', 'type'=>'web'],
			'fictitious'      => ['name' => 'Informasi Virtual', 'type'=>'fictitious'],
			'extends'         => ['name' => 'Data Perluasan', 'type'=>'extends'],
			'seo'             => ['name' => 'Informasi SEO', 'type'=>'seo'],
			'rich_content'    => ['name' => 'Perluasan Produk', 'type'=>'rich_content'],
			'home_recommend'    => ['name' => 'Rekomendasi Beranda', 'type'=>'home_recommend'],
		],
		'delete_only_goods_text'                => 'Hanya Produk',
		'delete_goods_and_images_text'          => 'Produk dan Gambar',
		// 动态表
		'form_table'                            => [
			'id'                      => 'ID Produk',
			'info'                    => 'Informasi Produk',
			'info_placeholder'        => 'Silakan masukkan nama produk/deskripsi singkat/kode/barcode/informasi SEO',
			'category_text'           => 'Kategori Produk',
			'brand_name'              => 'Merek',
			'price'                   => 'Harga Jual',
			'original_price'          => 'Harga Asli',
			'inventory'               => 'Total Stok',
			'is_shelves'              => 'Naik/Turun Rak',
			'is_deduction_inventory'  => 'Potong Stok',
			'site_type'               => 'Jenis Produk',
			'model'                   => 'Model Produk',
			'place_origin_name'       => 'Tempat Produksi',
			'give_integral'           => 'Rasio Poin Hadiah Pembelian',
			'buy_min_number'          => 'Jumlah Minimum Pembelian Sekali',
			'buy_max_number'          => 'Jumlah Maksimum Pembelian Sekali',
			'sales_count'             => 'Penjualan',
			'access_count'            => 'Jumlah Akses',
			'add_time'                => 'Waktu Dibuat',
			'upd_time'                => 'Waktu Diperbarui',
		],
	],

	// 商品分类
	'goodscategory'         => [
		'base_nav_title'                        => 'Kategori Produk',
	],

	// 商品评论
	'goodscomments'         => [
		'base_nav_title'                        => 'Ulasan Produk',
		// 动态表格
		'form_table'                            => [
			'user'               => 'Informasi Pengguna',
			'user_placeholder'   => 'Masukkan nama pengguna/nama panggilan/telepon/email',
			'goods'              => 'Informasi Dasar',
			'goods_placeholder'  => 'Masukkan nama produk/model',
			'business_type'      => 'Jenis Bisnis',
			'content'            => 'Konten Ulasan',
			'images'             => 'Gambar Ulasan',
			'rating'             => 'Rating',
			'reply'              => 'Konten Balasan',
			'is_show'            => 'Tampilkan',
			'is_anonymous'       => 'Anonim',
			'is_reply'           => 'Balas',
			'reply_time_time'    => 'Waktu Balasan',
			'add_time_time'      => 'Waktu Dibuat',
			'upd_time_time'      => 'Waktu Diperbarui',
		],
	],

	// 商品参数模板
	'goodsparamstemplate'   => [
		'detail_params_title'                   => 'Parameter Produk',
		// 动态表格
		'form_table'                            => [
			'category_id'   => 'Kategori Produk',
			'name'          => 'Nama',
			'is_enable'     => 'Aktif',
			'config_count'  => 'Jumlah Parameter',
			'add_time'      => 'Waktu Dibuat',
			'upd_time'      => 'Waktu Diperbarui',
		],
	],

	// 商品规格模板
	'goodsspectemplate'     => [
		// 动态表格
		'form_table'                            => [
			'category_id'  => 'Kategori Produk',
			'name'         => 'Nama',
			'is_enable'    => 'Aktif',
			'content'      => 'Nilai Spesifikasi',
			'add_time'     => 'Waktu Dibuat',
			'upd_time'     => 'Waktu Diperbarui',
		],
	],

	// 商品浏览
	'goodsbrowse'           => [
		// 动态表格
		'form_table'                            => [
			'user'               => 'Informasi Pengguna',
			'user_placeholder'   => 'Masukkan nama pengguna/nama panggilan/telepon/email',
			'goods'              => 'Informasi Produk',
			'goods_placeholder'  => 'Masukkan nama produk/deskripsi/informasi SEO',
			'price'              => 'Harga Jual',
			'original_price'     => 'Harga Asli',
			'add_time'           => 'Waktu Dibuat',
		],
	],

	// 商品购物车
	'goodscart'             => [
		// 动态表格
		'form_table'                            => [
			'user'               => 'Informasi Pengguna',
			'user_placeholder'   => 'Masukkan nama pengguna/nama panggilan/telepon/email',
			'goods'              => 'Informasi Produk',
			'goods_placeholder'  => 'Masukkan nama produk/deskripsi/informasi SEO',
			'price'              => 'Harga Jual',
			'original_price'     => 'Harga Asli',
			'add_time'           => 'Waktu Dibuat',
		],
	],

	// 商品收藏
	'goodsfavor'            => [
		// 动态表格
		'form_table'                            => [
			'user'               => 'Informasi Pengguna',
			'user_placeholder'   => 'Masukkan nama pengguna/nama panggilan/telepon/email',
			'goods'              => 'Informasi Produk',
			'goods_placeholder'  => 'Masukkan nama produk/deskripsi/informasi SEO',
			'price'              => 'Harga Jual',
			'original_price'     => 'Harga Asli',
			'add_time'           => 'Waktu Dibuat',
		],
	],

	// 友情链接
	'link'                  => [
		'base_nav_title'                        => 'Tautan Persahabatan',
		// 动态表格
		'form_table'                            => [
			'info'                => 'Nama',
			'url'                 => 'Alamat URL',
			'describe'            => 'Deskripsi',
			'is_enable'           => 'Aktif',
			'is_new_window_open'  => 'Buka di Jendela Baru',
			'sort'                => 'Urutan',
			'add_time'            => 'Waktu Dibuat',
			'upd_time'            => 'Waktu Diperbarui',
		],
	],

	// 导航管理
	'navigation'            => [
		// 基础导航
		'base_nav_list'                         => [
			['name' => 'Navigasi Tengah', 'type' => 'header'],
			['name' => 'Navigasi Bawah', 'type' => 'footer'],
		],
		// 添加类型列表
		'base_add_type_list'                    => [
			'custom'            => 'Kustom',
			'article'           => 'Artikel',
			'customview'        => 'Halaman Kustom',
			'goods_category'    => 'Kategori Produk',
			'design'            => 'Desain Halaman',
		],
		// 动态表格
		'form_table'                            => [
			'info'                => 'Nama Navigasi',
			'data_type'           => 'Jenis Data Navigasi',
			'is_show'             => 'Tampilkan',
			'is_new_window_open'  => 'Buka Jendela Baru',
			'sort'                => 'Urutan',
			'add_time'            => 'Waktu Dibuat',
			'upd_time'            => 'Waktu Diperbarui',
		],
	],

	// 订单管理
	'order'                 => [
		// 页面公共
		'page_common'           => [
			'order_id_empty'                    => 'ID pesanan salah',
			'payment_choice_tips'               => 'Silakan pilih metode pembayaran',
		],
		// 页面基础
		'form_delivery_title'                   => 'Operasi Pengiriman',
		'form_payment_title'                    => 'Operasi Pembayaran',
		'form_item_take'                        => 'Kode Pengambilan',
		'form_item_take_message'                => 'Masukkan kode pengambilan 4 digit',
		'form_item_express_add_name'            => 'Tambah Ekspres',
		'form_item_express_choice_win_name'     => 'Pilih Ekspres',
		'form_item_express_id'                  => 'Jenis Ekspres',
		'form_item_express_number'              => 'Nomor Resi Ekspres',
		'form_item_note'                        => 'Informasi Catatan',
		'form_item_note_message'                => 'Catatan maksimal 200 karakter',
		// 地址
		'detail_user_address_title'             => 'Alamat Pengiriman',
		'detail_user_address_name'              => 'Penerima',
		'detail_user_address_tel'               => 'Telepon Penerima',
		'detail_user_address_value'             => 'Alamat Lengkap',
		'detail_user_address_idcard'            => 'Informasi KTP',
		'detail_user_address_idcard_name'       => 'Nama',
		'detail_user_address_idcard_number'     => 'Nomor',
		'detail_user_address_idcard_pic'        => 'Foto',
		'detail_take_address_title'             => 'Alamat Pengambilan',
		'detail_take_address_contact'           => 'Informasi Kontak',
		'detail_take_address_value'             => 'Alamat Lengkap',
		'detail_fictitious_title'               => 'Informasi Kunci',
		// 订单售后
		'detail_aftersale_status'               => 'Status',
		'detail_aftersale_type'                 => 'Jenis',
		'detail_aftersale_price'                => 'Jumlah',
		'detail_aftersale_number'               => 'Kuantitas',
		'detail_aftersale_reason'               => 'Alasan',
		// 商品
		'detail_goods_title'                    => 'Produk Pesanan',
		'detail_payment_amount_less_tips'       => 'Perhatian, jumlah pembayaran pesanan ini kurang dari total harga',
		'detail_no_payment_tips'                => 'Perhatian, pesanan ini belum dibayar',
		// 动态表格
		'form_table'                            => [
			'goods'               => 'Informasi Dasar',
			'goods_placeholder'   => 'Masukkan ID pesanan/nomor pesanan/nama produk/model',
			'user'                => 'Informasi Pengguna',
			'user_placeholder'    => 'Masukkan nama pengguna/nama panggilan/telepon/email',
			'status'              => 'Status Pesanan',
			'pay_status'          => 'Status Pembayaran',
			'total_price'         => 'Total Harga',
			'pay_price'           => 'Jumlah Pembayaran',
			'price'               => 'Harga Satuan',
			'warehouse_name'      => 'Gudang Pengiriman',
			'order_model'         => 'Mode Pesanan',
			'client_type'         => 'Sumber',
			'address'             => 'Informasi Alamat',
			'take'                => 'Informasi Pengambilan',
			'refund_price'        => 'Jumlah Refund',
			'returned_quantity'   => 'Jumlah Retur',
			'buy_number_count'    => 'Total Pembelian',
			'increase_price'      => 'Jumlah Tambahan',
			'preferential_price'  => 'Jumlah Diskon',
			'payment_name'        => 'Metode Pembayaran',
			'user_note'           => 'Catatan Pengguna',
			'extension'           => 'Informasi Ekstensi',
			'express'             => 'Informasi Ekspres',
			'express_placeholder' => 'Masukkan nomor resi ekspres',
			'aftersale'           => 'Layanan Purna Jual Terbaru',
			'is_comments'         => 'Pengguna Memberikan Ulasan',
			'confirm_time'        => 'Waktu Konfirmasi',
			'pay_time'            => 'Waktu Pembayaran',
			'delivery_time'       => 'Waktu Pengiriman',
			'collect_time'        => 'Waktu Selesai',
			'cancel_time'         => 'Waktu Batal',
			'close_time'          => 'Waktu Tutup',
			'add_time'            => 'Waktu Dibuat',
			'upd_time'            => 'Waktu Diperbarui',
		],
		// 动态表格统计字段
		'form_table_stats'                      => [
			'total_price'        => 'Total Pesanan',
			'pay_price'          => 'Total Pembayaran',
			'buy_number_count'   => 'Total Produk',
			'refund_price'       => 'Jumlah Refund',
			'returned_quantity'  => 'Jumlah Retur',
		],
		// 快递表格
		'form_table_express'                    => [
			'name'    => 'Perusahaan Ekspres',
			'number'  => 'Nomor Resi Ekspres',
			'note'    => 'Catatan Ekspres',
			'time'    => 'Waktu Pengiriman',
		],
	],

	// 订单售后
	'orderaftersale'        => [
		'form_audit_title'                      => 'Operasi Audit',
		'form_refuse_title'                     => 'Operasi Penolakan',
		'form_user_info_title'                  => 'Informasi Pengguna',
		'form_apply_info_title'                 => 'Informasi Permohonan',
		'forn_apply_info_type'                  => 'Jenis',
		'forn_apply_info_price'                 => 'Jumlah',
		'forn_apply_info_number'                => 'Kuantitas',
		'forn_apply_info_reason'                => 'Alasan',
		'forn_apply_info_msg'                   => 'Penjelasan',
		// 动态表格
		'form_table'                            => [
			'goods'              => 'Informasi Dasar',
			'goods_placeholder'  => 'Masukkan ID pesanan/nomor pesanan/nama produk/model',
			'user'               => 'Informasi Pengguna',
			'user_placeholder'   => 'Masukkan nama pengguna/nama panggilan/telepon/email',
			'status'             => 'Status',
			'type'               => 'Jenis Permohonan',
			'reason'             => 'Alasan',
			'price'              => 'Jumlah Refund',
			'number'             => 'Jumlah Retur',
			'msg'                => 'Penjelasan Refund',
			'refundment'         => 'Jenis Refund',
			'voucher'            => 'Bukti',
			'express_name'       => 'Perusahaan Ekspres',
			'express_number'     => 'Nomor Resi Ekspres',
			'refuse_reason'      => 'Alasan Penolakan',
			'apply_time'         => 'Waktu Permohonan',
			'confirm_time'       => 'Waktu Konfirmasi',
			'delivery_time'      => 'Waktu Retur',
			'audit_time'         => 'Waktu Audit',
			'add_time'           => 'Waktu Dibuat',
			'upd_time'           => 'Waktu Diperbarui',
		],
		// 动态表格统计字段
		'form_table_stats'  => [
			'price'   => 'Total Refund',
			'number'  => 'Total Retur',
		],
	],

	// 支付方式
	'payment'               => [
		// 基础导航
		'base_nav_list'                         => [
			['name' => 'Terinstal', 'type' => 0],
			['name' => 'Belum Terinstal', 'type' => 1],
		],
		'base_nav_title'                        => 'Metode Pembayaran',
		'base_upload_payment_name'              => 'Unggah Pembayaran',
		'base_nav_store_payment_name'           => 'Unduh Lebih Banyak Metode Pembayaran',
		'upload_top_list_tips'                  => [
			[
				'name'  => '1. Nama kelas harus sama dengan nama file (tanpa .php), seperti Alipay.php maka ambil Alipay',
			],
			[
				'name'  => '2. Metode yang harus didefinisikan dalam kelas',
				'item'  => [
					'2.1. Metode konfigurasi Config',
					'2.2. Metode pembayaran Pay',
					'2.3. Metode callback Respond',
					'2.4. Metode callback asinkron Notify (opsional, jika tidak didefinisikan akan memanggil metode Respond)',
					'2.5. Metode pengembalian dana Refund (opsional, jika tidak didefinisikan tidak dapat memulai pengembalian dana jalur asli)',
				],
			],
			[
				'name'  => '3. Metode output konten kustom',
				'item'  => [
					'3.1. SuccessReturn pembayaran berhasil (opsional)',
					'3.2. ErrorReturn pembayaran gagal (opsional)',
				],
			]
		],
		'upload_top_tips_ps'                        => 'PS: Jika kondisi di atas tidak terpenuhi, plugin tidak dapat dilihat. Masukkan plugin ke dalam file .zip terkompresi untuk diunggah, mendukung beberapa plugin pembayaran dalam satu file terkompresi',
		// 动态表格
		'form_table'                            => [
			'name'            => 'Nama',
			'logo'            => 'LOGO',
			'version'         => 'Versi',
			'apply_version'   => 'Versi yang Berlaku',
			'apply_terminal'  => 'Terminal yang Berlaku',
			'author'          => 'Penulis',
			'desc'            => 'Deskripsi',
			'enable'          => 'Apakah Diaktifkan',
			'open_user'       => 'Terbuka untuk Pengguna',
		],
	],

	// 快递
	'express'               => [
		'base_nav_title'                        => 'Kurir',
	],

	// 主题管理
	'themeadmin'            => [
		'base_nav_list'                         => [
			['name' => 'Tema Saat Ini', 'type' => 'index'],
			['name' => 'Instalasi Tema', 'type' => 'upload'],
		],
		'base_upload_theme_name'                => 'Unggah Tema',
		'base_nav_store_theme_name'             => 'Unduh Lebih Banyak Tema',
		'list_author_title'                     => 'Penulis',
		'list_version_title'                    => 'Versi yang Berlaku',
		'form_theme_upload_tips'                => 'Unggah paket instalasi tema dalam format zip terkompresi',
	],

	// 主题数据
	'themedata'            => [
		'base_nav_title'                        => 'Data Tema',
		'upload_list_tips'                      => [
			'1. Pilih paket zip data tema yang telah diunduh',
			'2. Impor akan secara otomatis menambahkan satu data baru',
		],
		// 动态表格
		'form_table'                            => [
			'unique'    => 'Identifikasi Unik',
			'name'      => 'Nama',
			'type'      => 'Jenis Data',
			'theme'     => 'Tema',
			'view'      => 'Halaman',
			'is_enable' => 'Apakah Diaktifkan',
			'add_time'  => 'Waktu Ditambahkan',
			'upd_time'  => 'Waktu Diperbarui',
		],
	],

	// 用户中心导航
	'appcenternav'          => [
		'base_nav_title'                        => 'Navigasi Pusat Pengguna Mobile',
		// 动态表格
		'form_table'                            => [
			'name'           => 'Nama',
			'platform'       => 'Platform',
			'images_url'     => 'Ikon Navigasi',
			'event_type'     => 'Jenis Event',
			'event_value'    => 'Nilai Event',
			'desc'           => 'Deskripsi',
			'is_enable'      => 'Apakah Diaktifkan',
			'is_need_login'  => 'Apakah Perlu Login',
			'sort'           => 'Urutan',
			'add_time'       => 'Waktu Dibuat',
			'upd_time'       => 'Waktu Diperbarui',
		],
	],

	// 手机首页导航
	'apphomenav'            => [
		'base_nav_title'                        => 'Navigasi Beranda Mobile',
		// 动态表格
		'form_table'                            => [
			'name'           => 'Nama',
			'platform'       => 'Platform',
			'images'         => 'Ikon Navigasi',
			'event_type'     => 'Jenis Event',
			'event_value'    => 'Nilai Event',
			'is_enable'      => 'Apakah Diaktifkan',
			'is_need_login'  => 'Apakah Perlu Login',
			'sort'           => 'Urutan',
			'add_time'       => 'Waktu Dibuat',
			'upd_time'       => 'Waktu Diperbarui',
		],
	],

	// 支付日志
	'paylog'                => [
		'pay_request_title'                     => 'Log Permintaan Pembayaran',
		// 动态表格
		'form_table'                            => [
			'user'              => 'Informasi Pengguna',
			'user_placeholder'  => 'Masukkan username/nickname/telepon/email',
			'log_no'            => 'Nomor Pembayaran',
			'payment'           => 'Metode Pembayaran',
			'status'            => 'Status',
			'total_price'       => 'Jumlah Pesanan Bisnis',
			'pay_price'         => 'Jumlah Pembayaran',
			'business_type'     => 'Jenis Bisnis',
			'business_list'     => 'ID bisnis/nomor pesanan',
			'trade_no'          => 'Nomor Transaksi Platform Pembayaran',
			'buyer_user'        => 'Akun Pengguna Platform Pembayaran',
			'subject'           => 'Nama Pesanan',
			'pay_time'          => 'Waktu Pembayaran',
			'close_time'        => 'Waktu Penutupan',
			'add_time'          => 'Waktu Dibuat',
		],
	],

	// 支付请求日志
	'payrequestlog'         => [
		'base_nav_title'                        => 'Log Permintaan Pembayaran',
		// 动态表格
		'form_table'                            => [
			'business_type'    => 'Jenis Bisnis',
			'request_params'   => 'Parameter Permintaan',
			'response_data'    => 'Data Respons',
			'business_handle'  => 'Hasil Pemrosesan Bisnis',
			'request_url'      => 'Alamat URL permintaan',
			'server_port'      => 'Nomor Port',
			'server_ip'        => 'IP Server',
			'client_ip'        => 'IP Klien',
			'os'               => 'Sistem Operasi',
			'browser'          => 'Browser',
			'method'           => 'Jenis Permintaan',
			'scheme'           => 'Jenis HTTP',
			'version'          => 'Versi HTTP',
			'client'           => 'Detail Klien',
			'add_time'         => 'Waktu Dibuat',
			'upd_time'         => 'Waktu Diperbarui',
		],
	],

	// 退款日志
	'refundlog'               => [
		// 动态表格
		'form_table'                            => [
			'user'              => 'Informasi Pengguna',
			'user_placeholder'  => 'Masukkan username/nickname/telepon/email',
			'payment'           => 'Metode Pembayaran',
			'business_type'     => 'Jenis Bisnis',
			'business_id'       => 'ID pesanan bisnis',
			'trade_no'          => 'Nomor Transaksi Platform Pembayaran',
			'buyer_user'        => 'Akun Pengguna Platform Pembayaran',
			'refundment_text'   => 'Metode Pengembalian Dana',
			'refund_price'      => 'Jumlah Pengembalian Dana',
			'pay_price'         => 'Jumlah Pembayaran Pesanan',
			'msg'               => 'Deskripsi',
			'add_time_time'     => 'Waktu Pengembalian Dana',
		],
	],

	// 插件调用
	'plugins'               => [
		'back_to_plugins_admin'                 => 'Kembali ke Manajemen Aplikasi >>',
	],

	// 插件管理
	'pluginsadmin'          => [
		// 页面公共
		'page_common'           => [
			'not_enable_tips'                   => 'Silakan aktifkan terlebih dahulu dengan mengklik centang',
			'save_no_data_tips'                 => 'Tidak ada data plugin yang dapat disimpan',
		],
		// 基础导航
		'base_nav_title'                        => 'Aplikasi',
		'base_nav_list'                         => [
			['name' => 'Manajemen Aplikasi', 'type' => 'index'],
			['name' => 'Unggah Aplikasi', 'type' => 'upload'],
		],
		'base_upload_application_name'          => 'Unggah Aplikasi',
		'base_nav_more_plugins_download_name'   => 'Unduh Lebih Banyak Plugin',
		// 基础页面
		'base_search_input_placeholder'         => 'Masukkan nama/deskripsi',
		'base_top_tips_one'                     => 'Metode pengurutan daftar [ Pengurutan Kustom -> Terinstal Pertama ]',
		'base_top_tips_two'                     => 'Dapat diklik dan diseret untuk menyesuaikan urutan pemanggilan dan tampilan plugin',
		'base_open_setup_title'                 => 'Pengaturan Aktif',
		'data_list_author_title'                => 'Penulis',
		'data_list_author_url_title'            => 'Beranda',
		'data_list_version_title'               => 'Versi',
		'uninstall_confirm_tips'                => 'Uninstal mungkin akan kehilangan data konfigurasi dasar plugin yang tidak dapat dipulihkan, konfirmasi operasi?',
		'not_install_divide_title'              => 'Plugin berikut belum diinstal',
		'delete_plugins_text'                   => '1. Hanya hapus aplikasi',
		'delete_plugins_text_tips'              => '（Hanya menghapus kode aplikasi, mempertahankan data aplikasi）',
		'delete_plugins_data_text'              => '2. Hapus aplikasi dan hapus data',
		'delete_plugins_data_text_tips'         => '（Akan menghapus kode aplikasi dan data aplikasi）',
		'delete_plugins_ps_tips'                => 'PS: Semua operasi berikut tidak dapat dipulihkan, silakan beroperasi dengan hati-hati!',
		'delete_plugins_button_name'            => 'Hanya Hapus Aplikasi',
		'delete_plugins_data_button_name'       => 'Hapus Aplikasi dan Data',
		'cancel_delete_plugins_button_name'     => 'Pertimbangkan Lagi',
		'more_plugins_store_to_text'            => 'Pergi ke toko aplikasi untuk memilih lebih banyak plugin untuk memperkaya situs >>',
		'no_data_store_to_text'                 => 'Pergi ke toko aplikasi untuk memilih plugin untuk memperkaya situs >>',
		'plugins_category_title'                => 'Kategori Aplikasi',
		'plugins_category_admin_title'          => 'Manajemen Kategori',
		'plugins_menu_control_title'            => 'Menu Sisi Kiri',
	],

	// 插件分类
	'pluginscategory'       => [
		'base_nav_title'                        => 'Kategori Aplikasi',
	],

	// 安装页面
	'packageinstall'        => [
		'back_admin_title'                      => 'Kembali ke Admin',
		'get_loading_tips'                      => 'Sedang mengambil...',
	],

	// 角色管理
	'role'                  => [
		'base_nav_title'                        => 'Peran',
		'admin_not_modify_tips'                 => 'Super administrator secara default memiliki semua hak akses, tidak dapat diubah.',
		// 动态表格
		'form_table'                            => [
			'name'       => 'Nama Peran',
			'is_enable'  => 'Apakah Diaktifkan',
			'add_time'   => 'Waktu Dibuat',
			'upd_time'   => 'Waktu Diperbarui',
		],
	],

	// 权限管理
	'power'                 => [
		'base_nav_title'                        => 'Hak Akses',
		'top_tips_list'                         => [
			'1. Personel non-teknis profesional jangan mengoperasikan data halaman ini, kesalahan operasi dapat menyebabkan menu hak akses kacau.',
			'2. Menu hak akses dibagi menjadi dua jenis [ Penggunaan, Operasi ], menu penggunaan umumnya ditampilkan, menu operasi harus disembunyikan.',
			'3. Jika menu hak akses kacau, Anda dapat mengembalikan dengan menimpa data tabel [ '.MyConfig('database.connections.mysql.prefix').'power ].',
			'4. [ Super administrator, akun admin ] secara default memiliki semua hak akses, tidak dapat diubah.',
		],
		'content_top_tips_list'                 => [
			'1. Mengisi [ Nama Controller dan Nama Metode ] perlu sesuai dengan definisi controller dan metode yang dibuat',
			'2. Lokasi file controller [ app/admin/controller ], operasi ini hanya untuk pengembang',
			'3. Nama Controller/Nama Metode dan alamat URL kustom, salah satu dari keduanya harus diisi',
		],
	],

	// 快捷导航
	'quicknav'              => [
		'base_nav_title'                        => 'Navigasi Cepat',
		// 动态表格
		'form_table'                            => [
			'name'         => 'Nama',
			'platform'     => 'Platform',
			'images'       => 'Ikon Navigasi',
			'event_type'   => 'Jenis Event',
			'event_value'  => 'Nilai Event',
			'is_enable'    => 'Apakah Diaktifkan',
			'sort'         => 'Urutan',
			'add_time'     => 'Waktu Dibuat',
			'upd_time'     => 'Waktu Diperbarui',
		],
	],

	// 地区管理
	'region'                => [
		'base_nav_title'                        => 'Wilayah',
	],

	// 筛选价格
	'screeningprice'        => [
		'base_nav_title'                        => 'Filter Harga',
		'top_tips_list'                         => [
			'Harga minimum 0 - harga maksimum 100 berarti kurang dari 100',
			'Harga minimum 1000 - harga maksimum 0 berarti lebih dari 1000',
			'Harga minimum 100 - harga maksimum 500 berarti lebih besar atau sama dengan 100 dan kurang dari 500',
		],
	],

	// 首页轮播
	'slide'                 => [
		'base_nav_title'                        => 'Slideshow',
		// 动态表格
		'form_table'                            => [
			'name'         => 'Nama',
			'describe'     => 'Deskripsi',
			'platform'     => 'Platform',
			'images'       => 'Gambar',
			'event_type'   => 'Jenis Event',
			'event_value'  => 'Nilai Event',
			'is_enable'    => 'Apakah Diaktifkan',
			'sort'         => 'Urutan',
			'start_time'   => 'Waktu Mulai',
			'end_time'     => 'Waktu Berakhir',
			'add_time'     => 'Waktu Dibuat',
			'upd_time'     => 'Waktu Diperbarui',
		],
	],

	// 积分日志
	'integrallog'           => [
		// 动态表格
		'form_table'                            => [
			'user'                => 'Informasi Pengguna',
			'user_placeholder'    => 'Masukkan username/nickname/telepon/email',
			'type'                => 'Jenis Operasi',
			'operation_integral'  => 'Operasi Poin',
			'original_integral'   => 'Poin Asli',
			'new_integral'        => 'Poin Terbaru',
			'msg'                 => 'Alasan Operasi',
			'operation_id'        => 'ID Operator',
			'add_time_time'       => 'Waktu Operasi',
		],
	],
	// 消息日志
	'message'               => [
		// 动态表格
		'form_table'                            => [
			'user'                      => 'Informasi Pengguna',
			'user_placeholder'          => 'Masukkan nama pengguna/nama panggilan/telepon/email',
			'type'                      => 'Jenis Pesan',
			'business_type'             => 'Jenis Bisnis',
			'title'                     => 'Judul',
			'detail'                    => 'Detail',
			'is_read'                   => 'Sudah Dibaca',
			'user_is_delete_time_text'  => 'Apakah Pengguna Menghapus',
			'add_time_time'             => 'Waktu Kirim',
		],
	],

	// 短信日志
	'smslog'               => [
		// 动态表格
		'form_table'                            => [
			'platform'        => 'Platform SMS',
			'status'          => 'Status',
			'mobile'          => 'Ponsel',
			'template_value'  => 'Konten Template',
			'template_var'    => 'Variabel Template',
			'sign_name'       => 'Tanda Tangan SMS',
			'request_url'     => 'Antarmuka Permintaan',
			'request_params'  => 'Parameter Permintaan',
			'response_data'   => 'Data Respons',
			'reason'          => 'Alasan Gagal',
			'tsc'             => 'Waktu Proses (detik)',
			'add_time'        => 'Waktu Tambah',
			'upd_time'        => 'Waktu Update',
		],
	],

	// 邮件日志
	'emaillog'               => [
		// 动态表格
		'form_table'                            => [
			'email'           => 'Email Penerima',
			'status'          => 'Status',
			'title'           => 'Judul Email',
			'template_value'  => 'Konten Email',
			'template_var'    => 'Variabel Email',
			'reason'          => 'Alasan Gagal',
			'smtp_host'       => 'Server SMTP',
			'smtp_port'       => 'Port SMTP',
			'smtp_name'       => 'Nama Pengguna Email',
			'smtp_account'    => 'Email Pengirim',
			'smtp_send_name'  => 'Nama Pengirim',
			'tsc'             => 'Waktu Proses (detik)',
			'add_time'        => 'Waktu Tambah',
			'upd_time'        => 'Waktu Update',
		],
	],

	// sql控制台
	'sqlconsole'            => [
		'top_tips'                              => 'PS: Bukan pengembang harap jangan menjalankan pernyataan SQL sembarangan, operasi dapat menyebabkan seluruh database sistem terhapus.',
	],

	// 应用商店
	'store'                 => [
		'top_tips'                              => 'Daftar aplikasi unggulan ShopXO, di sini berkumpul pengembang ShopXO yang paling berpengalaman, dengan kemampuan teknis terkuat, dan paling terpercaya, memberikan perlindungan menyeluruh untuk kustomisasi plugin, gaya, dan template Anda.',
		'to_store_name'                         => 'Ke toko aplikasi untuk memilih plugin >>',
	],

	// 公共
	'common'                => [
		// 公共
		'admin_browser_title'                   => 'Sistem Manajemen Backend',
		'remove_cache_title'                    => 'Hapus Cache',
		'user_status_title'                     => 'Status Pengguna',
		'user_status_message'                   => 'Silakan pilih status pengguna',
		// 商品参数
		'form_goods_params_config_error_tips'   => 'Informasi konfigurasi parameter produk',
		'form_goods_params_copy_no_tips'        => 'Silakan tempel informasi konfigurasi terlebih dahulu',
		'form_goods_params_copy_error_tips'     => 'Format konfigurasi salah',
		'form_goods_params_type_message'        => 'Silakan pilih jenis tampilan parameter produk',
		'form_goods_params_params_name'         => 'Nama Parameter',
		'form_goods_params_params_message'      => 'Silakan isi nama parameter',
		'form_goods_params_value_name'          => 'Nilai Parameter',
		'form_goods_params_value_message'       => 'Silakan isi nilai parameter',
		'form_goods_params_move_type_tips'      => 'Konfigurasi jenis operasi salah',
		'form_goods_params_move_top_tips'       => 'Sudah di posisi teratas',
		'form_goods_params_move_bottom_tips'    => 'Sudah di posisi terbawah',
		'form_goods_params_thead_type_title'    => 'Rentang Tampilan',
		'form_goods_params_thead_name_title'    => 'Nama Parameter',
		'form_goods_params_thead_value_title'   => 'Nilai Parameter',
		'form_goods_params_row_add_title'       => 'Tambah Satu Baris',
		'form_goods_params_list_tips'           => [
			'1. Semua (ditampilkan di informasi dasar produk dan parameter detail)',
			'2. Detail (hanya ditampilkan di parameter detail produk)',
			'3. Dasar (hanya ditampilkan di informasi dasar produk)',
			'4. Operasi cepat akan menghapus data asli, muat ulang halaman dapat memulihkan data asli (hanya berlaku setelah menyimpan produk)',
		],
	],

	// 后台权限菜单
	'admin_power_menu_list' => [
		'config_index' => [
			'name'  => 'Sistem',
			'item'  => [
				'config_index'                 => 'Konfigurasi Sistem',
				'config_store'                 => 'Informasi Toko',
				'config_save'                  => 'Simpan Konfigurasi',
				'index_storeaccountsbind'      => 'Binding Akun Toko Aplikasi',
				'index_inspectupgrade'         => 'Pemeriksaan Update Sistem',
				'index_inspectupgradeconfirm'  => 'Konfirmasi Update Sistem',
				'index_stats'                  => 'Data Statistik Beranda',
				'index_income'                 => 'Data Statistik Beranda (Statistik Pendapatan)',
				'shortcutmenu_index'           => 'Fungsi Umum',
				'shortcutmenu_save'            => 'Tambah/Edit Fungsi Umum',
				'shortcutmenu_sort'            => 'Urutkan Fungsi Umum',
				'shortcutmenu_delete'          => 'Hapus Fungsi Umum',
			]
		],
		'site_index' => [
			'name'  => 'Situs',
			'item'  => [
				'site_index'                  => 'Pengaturan Situs',
				'site_save'                   => 'Edit Pengaturan Situs',
				'site_goodssearch'            => 'Pencarian Produk Pengaturan Situs',
				'layout_layoutindexhomesave'  => 'Manajemen Tata Letak Beranda',
				'sms_index'                   => 'Pengaturan SMS',
				'sms_save'                    => 'Edit Pengaturan SMS',
				'email_index'                 => 'Pengaturan Email',
				'email_save'                  => 'Pengaturan/Edit Email',
				'email_emailtest'             => 'Tes Pengiriman Email',
				'seo_index'                   => 'Pengaturan SEO',
				'seo_save'                    => 'Edit Pengaturan SEO',
				'agreement_index'             => 'Manajemen Perjanjian',
				'agreement_save'              => 'Edit Pengaturan Perjanjian',
			]
		],
		'power_index' => [
			'name'  => 'Wewenang',
			'item'  => [
				'admin_index'        => 'Daftar Administrator',
				'admin_saveinfo'     => 'Halaman Tambah/Edit Administrator',
				'admin_save'         => 'Tambah/Edit Administrator',
				'admin_delete'       => 'Hapus Administrator',
				'admin_detail'       => 'Detail Administrator',
				'role_index'         => 'Manajemen Peran',
				'role_saveinfo'      => 'Halaman Tambah/Edit Grup Peran',
				'role_save'          => 'Tambah/Edit Grup Peran',
				'role_delete'        => 'Hapus Peran',
				'role_statusupdate'  => 'Update Status Peran',
				'role_detail'        => 'Detail Peran',
				'power_index'        => 'Alokasi Wewenang',
				'power_save'         => 'Tambah/Edit Wewenang',
				'power_statusupdate' => 'Update Status Wewenang',
				'power_delete'       => 'Hapus Wewenang',
			]
		],
		'user_index' => [
			'name'  => 'Pengguna',
			'item'  => [
				'user_index'            => 'Daftar Pengguna',
				'user_saveinfo'         => 'Halaman Edit/Tambah Pengguna',
				'user_save'             => 'Tambah/Edit Pengguna',
				'user_delete'           => 'Hapus Pengguna',
				'user_detail'           => 'Detail Pengguna',
				'useraddress_index'     => 'Alamat Pengguna',
				'useraddress_saveinfo'  => 'Halaman Edit Alamat Pengguna',
				'useraddress_save'      => 'Edit Alamat Pengguna',
				'useraddress_delete'    => 'Hapus Alamat Pengguna',
				'useraddress_detail'    => 'Detail Alamat Pengguna',
			]
		],
		'goods_index' => [
			'name'  => 'Produk',
			'item'  => [
				'goods_index'                       => 'Manajemen Produk',
				'goods_saveinfo'                    => 'Halaman Tambah/Edit Produk',
				'goods_save'                        => 'Tambah/Edit Produk',
				'goods_delete'                      => 'Hapus Produk',
				'goods_statusupdate'                => 'Update Status Produk',
				'goods_basetemplate'                => 'Dapatkan Template Dasar Produk',
				'goods_detail'                      => 'Detail Produk',
				'goodscategory_index'               => 'Kategori Produk',
				'goodscategory_save'                => 'Tambah/Edit Kategori Produk',
				'goodscategory_statusupdate'        => 'Update Status Kategori Produk',
				'goodscategory_delete'              => 'Hapus Kategori Produk',
				'goodsparamstemplate_index'         => 'Parameter Produk',
				'goodsparamstemplate_delete'        => 'Hapus Parameter Produk',
				'goodsparamstemplate_statusupdate'  => 'Update Status Parameter Produk',
				'goodsparamstemplate_saveinfo'      => 'Halaman Tambah/Edit Parameter Produk',
				'goodsparamstemplate_save'          => 'Tambah/Edit Parameter Produk',
				'goodsparamstemplate_detail'        => 'Detail Parameter Produk',
				'goodsspectemplate_index'           => 'Spesifikasi Produk',
				'goodsspectemplate_delete'          => 'Hapus Spesifikasi Produk',
				'goodsspectemplate_statusupdate'    => 'Update Status Spesifikasi Produk',
				'goodsspectemplate_saveinfo'        => 'Halaman Tambah/Edit Spesifikasi Produk',
				'goodsspectemplate_save'            => 'Tambah/Edit Spesifikasi Produk',
				'goodsspectemplate_detail'          => 'Detail Spesifikasi Produk',
				'goodscomments_detail'              => 'Detail Komentar Produk',
				'goodscomments_index'               => 'Komentar Produk',
				'goodscomments_reply'               => 'Balas Komentar Produk',
				'goodscomments_delete'              => 'Hapus Komentar Produk',
				'goodscomments_statusupdate'        => 'Update Status Komentar Produk',
				'goodscomments_saveinfo'            => 'Halaman Tambah/Edit Komentar Produk',
				'goodscomments_save'                => 'Tambah/Edit Komentar Produk',
				'goodsbrowse_index'                 => 'Jelajahi Produk',
				'goodsbrowse_delete'                => 'Hapus Jelajahi Produk',
				'goodsbrowse_detail'                => 'Detail Jelajahi Produk',
				'goodsfavor_index'                  => 'Favorit Produk',
				'goodsfavor_delete'                 => 'Hapus Favorit Produk',
				'goodsfavor_detail'                 => 'Detail Favorit Produk',
				'goodscart_index'                   => 'Keranjang Belanja Produk',
				'goodscart_delete'                  => 'Hapus Keranjang Belanja Produk',
				'goodscart_detail'                  => 'Detail Keranjang Belanja Produk',
			]
		],
		'order_index' => [
			'name'  => 'Pesanan',
			'item'  => [
				'order_index'             => 'Manajemen Pesanan',
				'order_delete'            => 'Hapus Pesanan',
				'order_cancel'            => 'Batalkan Pesanan',
				'order_delivery'          => 'Pengiriman Pesanan',
				'order_collect'           => 'Penerimaan Pesanan',
				'order_pay'               => 'Pembayaran Pesanan',
				'order_confirm'           => 'Konfirmasi Pesanan',
				'order_detail'            => 'Detail Pesanan',
				'orderaftersale_index'    => 'Layanan Purna Jual Pesanan',
				'orderaftersale_delete'   => 'Hapus Layanan Purna Jual Pesanan',
				'orderaftersale_cancel'   => 'Batalkan Layanan Purna Jual Pesanan',
				'orderaftersale_audit'    => 'Audit Layanan Purna Jual Pesanan',
				'orderaftersale_confirm'  => 'Konfirmasi Layanan Purna Jual Pesanan',
				'orderaftersale_refuse'   => 'Tolak Layanan Purna Jual Pesanan',
				'orderaftersale_detail'   => 'Detail Layanan Purna Jual Pesanan',
			]
		],
		'navigation_index' => [
			'name'  => 'Website',
			'item'  => [
				'navigation_index'         => 'Manajemen Navigasi',
				'navigation_save'          => 'Tambah/Edit Navigasi',
				'navigation_delete'        => 'Hapus Navigasi',
				'navigation_statusupdate'  => 'Update Status Navigasi',
				'customview_index'         => 'Halaman Kustom',
				'customview_saveinfo'      => 'Halaman Tambah/Edit Halaman Kustom',
				'customview_save'          => 'Tambah/Edit Halaman Kustom',
				'customview_delete'        => 'Hapus Halaman Kustom',
				'customview_statusupdate'  => 'Update Status Halaman Kustom',
				'customview_detail'        => 'Detail Halaman Kustom',
				'link_index'               => 'Tautan Persahabatan',
				'link_saveinfo'            => 'Halaman Tambah/Edit Tautan Persahabatan',
				'link_save'                => 'Tambah/Edit Tautan Persahabatan',
				'link_delete'              => 'Hapus Tautan Persahabatan',
				'link_statusupdate'        => 'Update Status Tautan Persahabatan',
				'link_detail'              => 'Detail Tautan Persahabatan',
				'themeadmin_index'         => 'Manajemen Tema',
				'themeadmin_save'          => 'Tambah/Edit Manajemen Tema',
				'themeadmin_upload'        => 'Upload dan Instal Tema',
				'themeadmin_delete'        => 'Hapus Tema',
				'themeadmin_download'      => 'Download Tema',
				'themedata_index'          => 'Data Tema',
				'themedata_saveinfo'       => 'Halaman Tambah/Edit Data Tema',
				'themedata_save'           => 'Tambah/Edit Data Tema',
				'themedata_upload'         => 'Upload Data Tema',
				'themedata_delete'         => 'Hapus Data Tema',
				'themedata_download'       => 'Download Data Tema',
				'themedata_detail'         => 'Detail Data Tema',
				'themedata_goodssearch'    => 'Pencarian Produk Data Tema',
				'themedata_articlesearch'  => 'Pencarian Artikel Data Tema',
				'slide_index'              => 'Slide Beranda',
				'slide_saveinfo'           => 'Halaman Tambah/Edit Slide',
				'slide_save'               => 'Tambah/Edit Slide',
				'slide_statusupdate'       => 'Update Status Slide',
				'slide_delete'             => 'Hapus Slide',
				'slide_detail'             => 'Detail Slide',
				'screeningprice_index'     => 'Harga Penyaringan',
				'screeningprice_save'      => 'Tambah/Edit Harga Penyaringan',
				'screeningprice_delete'    => 'Hapus Harga Penyaringan',
				'region_index'             => 'Manajemen Wilayah',
				'region_save'              => 'Tambah/Edit Wilayah',
				'region_statusupdate'      => 'Update Status Wilayah',
				'region_delete'            => 'Hapus Wilayah',
				'region_codedata'          => 'Dapatkan Data Kode Wilayah',
				'express_index'            => 'Manajemen Ekspres',
				'express_save'             => 'Tambah/Edit Ekspres',
				'express_delete'           => 'Hapus Ekspres',
				'payment_index'            => 'Metode Pembayaran',
				'payment_saveinfo'         => 'Halaman Instal/Edit Metode Pembayaran',
				'payment_save'             => 'Instal/Edit Metode Pembayaran',
				'payment_delete'           => 'Hapus Metode Pembayaran',
				'payment_install'          => 'Instal Metode Pembayaran',
				'payment_statusupdate'     => 'Update Status Metode Pembayaran',
				'payment_uninstall'        => 'Uninstal Metode Pembayaran',
				'payment_upload'           => 'Upload Metode Pembayaran',
				'quicknav_index'           => 'Navigasi Cepat',
				'quicknav_saveinfo'        => 'Halaman Tambah/Edit Navigasi Cepat',
				'quicknav_save'            => 'Tambah/Edit Navigasi Cepat',
				'quicknav_statusupdate'    => 'Update Status Navigasi Cepat',
				'quicknav_delete'          => 'Hapus Navigasi Cepat',
				'quicknav_detail'          => 'Detail Navigasi Cepat',
				'design_index'             => 'Desain Halaman',
				'design_saveinfo'          => 'Halaman Tambah/Edit Desain Halaman',
				'design_save'              => 'Tambah/Edit Desain Halaman',
				'design_statusupdate'      => 'Update Status Desain Halaman',
				'design_upload'            => 'Impor Desain Halaman',
				'design_download'          => 'Download Desain Halaman',
				'design_sync'              => 'Sinkronisasi Desain Halaman dengan Beranda',
				'design_delete'            => 'Hapus Desain Halaman',
			]
		],
		'brand_index' => [
			'name'  => 'Merek',
			'item'  => [
				'brand_index'           => 'Manajemen Merek',
				'brand_saveinfo'        => 'Halaman Tambah/Edit Merek',
				'brand_save'            => 'Tambah/Edit Merek',
				'brand_statusupdate'    => 'Update Status Merek',
				'brand_delete'          => 'Hapus Merek',
				'brand_detail'          => 'Detail Merek',
				'brandcategory_index'   => 'Kategori Merek',
				'brandcategory_save'    => 'Tambah/Edit Kategori Merek',
				'brandcategory_delete'  => 'Hapus Kategori Merek',
			]
		],
		'warehouse_index' => [
			'name'  => 'Gudang',
			'item'  => [
				'warehouse_index'               => 'Manajemen Gudang',
				'warehouse_saveinfo'            => 'Halaman Tambah/Edit Gudang',
				'warehouse_save'                => 'Tambah/Edit Gudang',
				'warehouse_delete'              => 'Hapus Gudang',
				'warehouse_statusupdate'        => 'Update Status Gudang',
				'warehouse_detail'              => 'Detail Gudang',
				'warehousegoods_index'          => 'Manajemen Barang Gudang',
				'warehousegoods_detail'         => 'Detail Barang Gudang',
				'warehousegoods_delete'         => 'Hapus Barang Gudang',
				'warehousegoods_statusupdate'   => 'Update Status Barang Gudang',
				'warehousegoods_goodssearch'    => 'Pencarian Barang Gudang',
				'warehousegoods_goodsadd'       => 'Pencarian Tambah Barang Gudang',
				'warehousegoods_goodsdel'       => 'Pencarian Hapus Barang Gudang',
				'warehousegoods_inventoryinfo'  => 'Halaman Edit Stok Barang Gudang',
				'warehousegoods_inventorysave'  => 'Edit Stok Barang Gudang',
			]
		],
		'app_index' => [
			'name'  => 'Ponsel',
			'item'  => [
				'appconfig_index'            => 'Konfigurasi Dasar',
				'appconfig_save'             => 'Simpan Konfigurasi Dasar',
				'apphomenav_index'           => 'Navigasi Beranda',
				'apphomenav_saveinfo'        => 'Halaman Tambah/Edit Navigasi Beranda',
				'apphomenav_save'            => 'Tambah/Edit Navigasi Beranda',
				'apphomenav_statusupdate'    => 'Update Status Navigasi Beranda',
				'apphomenav_delete'          => 'Hapus Navigasi Beranda',
				'apphomenav_detail'          => 'Detail Navigasi Beranda',
				'appcenternav_index'         => 'Navigasi Pusat Pengguna',
				'appcenternav_saveinfo'      => 'Halaman Tambah/Edit Navigasi Pusat Pengguna',
				'appcenternav_save'          => 'Tambah/Edit Navigasi Pusat Pengguna',
				'appcenternav_statusupdate'  => 'Update Status Navigasi Pusat Pengguna',
				'appcenternav_delete'        => 'Hapus Navigasi Pusat Pengguna',
				'appcenternav_detail'        => 'Detail Navigasi Pusat Pengguna',
				'appmini_index'              => 'Daftar Mini Program',
				'appmini_created'            => 'Generate Paket Mini Program',
				'appmini_delete'             => 'Hapus Paket Mini Program',
				'appmini_themeupload'        => 'Upload Tema Mini Program',
				'appmini_themesave'          => 'Ganti Tema Mini Program',
				'appmini_themedelete'        => 'Ganti Tema Mini Program',
				'appmini_themedownload'      => 'Download Tema Mini Program',
				'appmini_config'             => 'Konfigurasi Mini Program',
				'appmini_save'               => 'Simpan Konfigurasi Mini Program',
			]
		],
		'article_index' => [
			'name'  => 'Artikel',
			'item'  => [
				'article_index'           => 'Manajemen Artikel',
				'article_saveinfo'        => 'Halaman Tambah/Edit Artikel',
				'article_save'            => 'Tambah/Edit Artikel',
				'article_delete'          => 'Hapus Artikel',
				'article_statusupdate'    => 'Update Status Artikel',
				'article_detail'          => 'Detail Artikel',
				'articlecategory_index'   => 'Kategori Artikel',
				'articlecategory_save'    => 'Edit/Tambah Kategori Artikel',
				'articlecategory_delete'  => 'Hapus Kategori Artikel',
			]
		],
		'data_index' => [
			'name'  => 'Data',
			'item'  => [
				'message_index'         => 'Manajemen Pesan',
				'message_delete'        => 'Hapus Pesan',
				'message_detail'        => 'Detail Pesan',
				'paylog_index'          => 'Log Pembayaran',
				'paylog_detail'         => 'Detail Log Pembayaran',
				'paylog_close'          => 'Tutup Log Pembayaran',
				'payrequestlog_index'   => 'Daftar Log Permintaan Pembayaran',
				'payrequestlog_detail'  => 'Detail Log Permintaan Pembayaran',
				'refundlog_index'       => 'Log Refund',
				'refundlog_detail'      => 'Detail Log Refund',
				'integrallog_index'     => 'Log Poin',
				'integrallog_detail'    => 'Detail Log Poin',
				'smslog_index'          => 'Log SMS',
				'smslog_detail'         => 'Detail Log SMS',
			]
		],
		'store_index' => [
			'name'  => 'Aplikasi',
			'item'  => [
				'pluginsadmin_index'            => 'Manajemen Aplikasi',
				'plugins_index'                 => 'Manajemen Panggilan Aplikasi',
				'pluginsadmin_saveinfo'         => 'Halaman Tambah/Edit Aplikasi',
				'pluginsadmin_save'             => 'Tambah/Edit Aplikasi',
				'pluginsadmin_statusupdate'     => 'Update Status Aplikasi',
				'pluginsadmin_delete'           => 'Hapus Aplikasi',
				'pluginsadmin_upload'           => 'Upload Aplikasi',
				'pluginsadmin_download'         => 'Paket Aplikasi',
				'pluginsadmin_install'          => 'Install Aplikasi',
				'pluginsadmin_uninstall'        => 'Uninstall Aplikasi',
				'pluginsadmin_sortsave'         => 'Simpan Urutan Aplikasi',
				'store_index'                   => 'Toko Aplikasi',
				'packageinstall_index'          => 'Halaman Install Paket Software',
				'packageinstall_install'        => 'Install Paket Software',
				'packageupgrade_upgrade'        => 'Update Paket Software',
				'pluginscategory_index'         => 'Kategori Aplikasi',
				'pluginscategory_save'          => 'Tambah/Edit Kategori Aplikasi',
				'pluginscategory_statusupdate'  => 'Update Status Kategori Aplikasi',
				'pluginscategory_delete'        => 'Hapus Kategori Aplikasi',
			]
		],
		'tool_index' => [
			'name'  => 'Alat',
			'item'                  => [
				'cache_index'           => 'Manajemen Cache',
				'cache_statusupdate'    => 'Update Cache Situs',
				'cache_templateupdate'  => 'Update Cache Template',
				'cache_moduleupdate'    => 'Update Cache Modul',
				'cache_logdelete'       => 'Hapus Log',
				'sqlconsole_index'      => 'Konsol SQL',
				'sqlconsole_implement'  => 'Eksekusi SQL',
			]
		],
		'global_index' => [
			'name'  => 'Mata Uang',
			'item'                  => [
				'currency_index'           => 'Manajemen Mata Uang',
			]
		],
	],

	// 货币
	'currency'               => [
		'name'						 => 'Mata Uang',
		'update_rates_name'          => 'Update Nilai Tukar',
		'update_rates_tips'          => 'Yakin akan update semua nilai tukar mata uang?',
		'update_rates_loading'       => 'Sedang mengupdate...',

		// 动态表格
		'form_table'                 => [
			'name' => 'Nama Mata Uang',
			'code' => 'Kode Mata Uang',
			'symbol' => 'Simbol Mata Uang',
			'symbol_location' => 'Posisi Simbol',
			'symbol_location_before' => 'Depan',
			'symbol_location_after' => 'Belakang',
			'rate' => 'Nilai Tukar',
			'base_currency' => 'Mata Uang Dasar',
			'yes' => 'Ya',
			'no' => 'Tidak',
			'is_enable' => 'Apakah Diaktifkan',
			'upd_time' => 'Waktu Update',
			'operate' => 'Operasi',
			'currency_name' => 'Silakan masukkan nama mata uang',
			'currency_code' => 'Tiga karakter, seperti USD',
			'currency_code_length' => 'Silakan masukkan kode mata uang 3 karakter',
			'currency_symbol' => 'Seperti $, ¥',
			'input_currency_symbol' => 'Silakan masukkan simbol mata uang',
			'exchange_rate' => 'Nilai tukar relatif terhadap mata uang dasar',
			'valid_exchange_rate' => 'Silakan masukkan nilai tukar yang valid',
			'symbol_position' => 'Silakan pilih posisi simbol',
			'example' => 'Contoh',
			'is_base_currency' => 'Silakan pilih apakah mata uang dasar',
			'base_currency_note' => 'Setelah diatur sebagai mata uang dasar, nilai tukar mata uang lain akan dihitung relatif terhadap mata uang ini. Hanya boleh ada satu mata uang dasar dalam sistem.',
			'sort_order' => 'Urutan',
			'sort_order_desc' => 'Angka yang lebih kecil lebih di depan',
			'number_range' => 'Silakan masukkan angka antara 0-255',
			'save' => 'Simpan',
			'saving' => 'Sedang menyimpan...',
			'base_currency_not_found' => 'Mata uang dasar tidak ditemukan',
			'invalid_id' => 'ID salah',
			'cannot_delete_base_currency' => 'Tidak dapat menghapus mata uang dasar',
			'invalid_status' => 'Status salah',
			'invalid_field' => 'Field operasi salah',
			'cannot_disable_base_currency' => 'Tidak dapat menonaktifkan mata uang dasar',

		],
	],
];
?>