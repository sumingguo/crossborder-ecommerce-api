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
 * 模块语言包-印度尼西亚语
 * @author   Devil
 * @blog     http://gong.gg/
 * @version  0.0.1
 * @datetime 2016-12-01T21:51:08+0800
 */
return [
	// 页面公共
	'common'            => [
		// 公共
		'shop_home_title'                       => 'Beranda Toko',
		'back_to_the_home_title'                => 'Kembali ke Beranda',
		'all_category_text'                     => 'Semua Kategori',
		'login_title'                           => 'Masuk',
		'register_title'                        => 'Daftar',
		'logout_title'                          => 'Keluar',
		'cancel_text'                           => 'Batal',
		'save_text'                             => 'Simpan',
		'more_text'                             => 'Lebih Banyak',
		'processing_in_text'                    => 'Sedang Diproses...',
		'upload_in_text'                        => 'Sedang Diunggah...',
		'navigation_main_quick_name'            => 'Pintu Masuk Lainnya',
		'no_relevant_data_tips'                 => 'Tidak ada data terkait',
		'avatar_upload_title'                   => 'Unggah Avatar',
		'choice_images_text'                    => 'Pilih Gambar',
		'choice_images_error_tips'              => 'Silakan pilih gambar yang akan diunggah',
		'confirm_upload_title'                  => 'Konfirmasi Unggah',
		// 公共顶部小导航-左侧导航
		'header_top_nav_left_not_login_first'   => 'Selamat Datang',
		'header_top_nav_left_login_first'       => 'Halo',
		'header_top_nav_left_login_last'        => ', selamat datang di',
		// 搜索
		'search_input_placeholder'              => 'Pencarian itu mudah ^_^ !',
		'search_button_text'                    => 'Cari',
		// 用户
		'avatar_upload_tips'                    => [
			'Silakan perbesar, perkecil, dan pindahkan kotak seleksi di area kerja, pilih area yang akan dipotong, rasio pemotongan tetap;',
			'Efek setelah pemotongan ditampilkan di pratinjau sisi kanan, akan berlaku setelah konfirmasi pengajuan;',
		],
		'close_user_register_tips'              => 'Pendaftaran pengguna sementara ditutup',
		'close_user_login_tips'                 => 'Login pengguna sementara ditutup',
		// 底部
		'footer_icp_filing_text'                => 'ICP Filing',
		'footer_public_security_filing_text'    => 'Filing Keamanan Publik',
		'footer_business_license_text'          => 'Tampilan Lisensi Bisnis Elektronik',
		// 购物车
		'user_cart_success_modal_tips'          => 'Produk berhasil ditambahkan ke keranjang!',
		'user_cart_success_modal_text_first'    => 'Keranjang belanja berisi',
		'user_cart_success_modal_text_last'     => 'item',
		'user_cart_success_modal_cart_title'    => 'Ke Keranjang untuk Checkout',
		'user_cart_success_modal_buy_title'     => 'Lanjutkan Belanja',
	],

	// 首页
	'index'             => [
		'banner_right_already_login_first'      => 'Hai,',
		'banner_right_not_login_first'          => 'Halo, selamat datang di',
		'banner_right_article_title'            => 'Berita Utama',
		'design_base_nav_title'                 => 'Desain Beranda',
	],

	// 商品
	'goods'             => [
		// 页面公共
		'page_common'       => [
			'comment_no_data_tips'              => 'Tidak ada data komentar',
		],
		// 基础
		'goods_no_data_tips'                    => 'Produk tidak ada atau telah dihapus',
		'panel_can_choice_spec_name'            => 'Spesifikasi Pilihan',
		'recommend_goods_title'                 => 'Sering Dilihat',
		'dynamic_scoring_name'                  => 'Penilaian Dinamis',
		'no_scoring_data_tips'                  => 'Tidak ada data penilaian',
		'no_comments_data_tips'                 => 'Tidak ada data ulasan',
		'comments_first_name'                   => 'Dikomentar pada',
		'admin_reply_name'                      => 'Balasan Admin：',
		'qrcode_mobile_buy_name'                => 'Beli via Mobile',
	],

	// 商品搜索
	'search'            => [
		'base_nav_title'                        => 'Pencarian Produk',
		'filter_out_first_text'                 => 'Disaring',
		'filter_out_last_data_text'             => 'data',
	],

	// 商品分类
	'category'          => [
		'base_nav_title'                        => 'Kategori Produk',
		'no_category_data_tips'                 => 'Tidak ada data kategori',
		'no_sub_category_data_tips'             => 'Tidak ada data sub-kategori',
		'view_category_sub_goods_name'          => 'Lihat Produk dalam Kategori',
	],

	// 购物车
	'cart'              => [
		// 页面公共
		'page_common'       => [
			'goods_no_choice_tips'              => 'Silakan pilih produk',
		],
		// 基础
		'base_nav_title'                        => 'Keranjang Belanja',
		'goods_list_thead_base'                 => 'Info Produk',
		'goods_list_thead_price'                => 'Harga Satuan',
		'goods_list_thead_number'               => 'Jumlah',
		'goods_list_thead_total'                => 'Total',
		'goods_item_total_name'                 => 'Total Harga',
		'summary_selected_goods_name'           => 'Produk Terpilih',
		'summary_selected_goods_unit'           => 'item',
		'summary_nav_goods_total'               => 'Total：',
		'summary_nav_button_name'               => 'Checkout',
		'no_cart_data_tips'                     => 'Keranjang belanja Anda masih kosong, Anda dapat',
		'no_cart_data_my_favor_name'            => 'Favorit Saya',
		'no_cart_data_my_order_name'            => 'Pesanan Saya',
	],

	// 订单确认
	'buy'               => [
		// 页面公共
		'page_common'       => [
			'address_choice_tips'               => 'Silakan pilih alamat',
			'payment_choice_tips'               => 'Silakan pilih metode pembayaran',
		],
		// 基础
		'base_nav_title'                        => 'Konfirmasi Pesanan',
		'exhibition_not_allow_submit_tips'      => 'Mode pameran tidak mengizinkan pengajuan pesanan',
		'buy_item_order_title'                  => 'Info Pesanan',
		'buy_item_payment_title'                => 'Pilih Pembayaran',
		'confirm_delivery_address_name'         => 'Konfirmasi Alamat Pengiriman',
		'use_new_address_name'                  => 'Tambah Alamat Baru',
		'no_address_info_tips'                  => 'Tidak ada info alamat！',
		'confirm_extraction_address_name'       => 'Konfirmasi Alamat Titik Pengambilan',
		'choice_take_address_name'              => 'Pilih Alamat Pengambilan',
		'no_take_address_tips'                  => 'Silakan hubungi admin untuk mengkonfigurasi alamat titik pengambilan',
		'no_address_tips'                       => 'Tidak ada alamat',
		'extraction_list_choice_title'          => 'Pilihan Titik Pengambilan',
		'goods_list_thead_base'                 => 'Info Produk',
		'goods_list_thead_price'                => 'Harga Satuan',
		'goods_list_thead_number'               => 'Jumlah',
		'goods_list_thead_total'                => 'Total',
		'goods_item_total_name'                 => 'Total Harga',
		'not_goods_tips'                        => 'Tidak ada produk',
		'not_payment_tips'                      => 'Tidak ada metode pembayaran',
		'user_message_title'                    => 'Pesan Pembeli',
		'user_message_placeholder'              => 'Opsional, disarankan mengisi keterangan yang telah disepakati dengan penjual',
		'summary_title'                         => 'Total Bayar：',
		'summary_contact_name'                  => 'Kontak：',
		'summary_address'                       => 'Alamat：',
		'summary_submit_order_name'             => 'Ajukan Pesanan',
		'payment_layer_title'                   => 'Mengarahkan ke pembayaran, jangan tutup halaman',
		'payment_layer_content'                 => 'Pembayaran gagal atau tidak merespons dalam waktu lama',
		'payment_layer_order_button_text'       => 'Pesanan Saya',
		'payment_layer_tips'                    => 'kemudian dapat mengulangi pembayaran',
	],

	// 文章
	'article'            => [
		'category_base_nav_title'               => 'Semua Artikel',
		'article_no_data_tips'                  => 'Artikel tidak ada atau telah dihapus',
		'article_id_params_tips'                => 'ID artikel salah',
		'release_time'                          => 'Waktu Rilis：',
		'view_number'                           => 'Jumlah Tampilan：',
		'prev_article'                          => 'Sebelumnya：',
		'next_article'                          => 'Selanjutnya：',
		'article_category_name'                 => 'Kategori Artikel',
		'recommended_article_name'              => 'Artikel Rekomendasi',
		'article_nav_text'                      => 'Navigasi Sidebar',
		'article_search_placeholder'            => 'Masukkan kata kunci untuk pencarian',
	],

	// 自定义页面
	'customview'        => [
		'custom_view_no_data_tips'              => 'Halaman tidak ada atau telah dihapus',
	],

	// 页面设计
	'design'            => [
		'design_no_data_tips'                   => 'Halaman tidak ada atau telah dihapus',
	],

	// 订单管理
	'order'             => [
		// 页面公共
		'page_common'       => [
			'order_id_empty'                    => 'ID pesanan salah',
			'payment_choice_tips'               => 'Silakan pilih metode pembayaran',
			'rating_string'                     => 'Sangat Buruk,Buruk,Biasa,Baik,Sangat Baik',
			'not_choice_data_tips'              => 'Silakan pilih data terlebih dahulu',
			'pay_url_empty_tips'                => 'URL pembayaran salah',
		],
		// 基础
		'base_nav_title'                        => 'Pesanan Saya',
		'detail_base_nav_title'                 => 'Detail Pesanan',
		'detail_take_title'                     => 'Alamat Pengambilan',
		'detail_shipping_address_title'         => 'Alamat Pengiriman',
		'comments_base_nav_title'               => 'Ulasan Pesanan',
		'batch_payment_name'                    => 'Pembayaran Batch',
		'comments_goods_list_thead_base'        => 'Info Produk',
		'comments_goods_list_thead_price'       => 'Harga Satuan',
		'comments_goods_list_thead_content'     => 'Konten Ulasan',
		'form_you_have_commented_tips'          => 'Anda sudah memberikan ulasan',
		'form_payment_title'                    => 'Pembayaran',
		'form_payment_no_data_tips'             => 'Tidak ada metode pembayaran',
		'order_base_title'                      => 'Info Pesanan',
		'order_status_title'                    => 'Status Pesanan',
		'order_consignee_title'                 => 'Penerima',
		'order_phone_title'                     => 'Nomor HP',
		'order_base_warehouse_title'            => 'Layanan Pengiriman：',
		'order_base_model_title'                => 'Mode Pesanan：',
		'order_base_order_no_title'             => 'Nomor Pesanan：',
		'order_base_status_title'               => 'Status Pesanan：',
		'order_base_pay_status_title'           => 'Status Pembayaran：',
		'order_base_payment_title'              => 'Metode Pembayaran：',
		'order_base_total_price_title'          => 'Total Harga Pesanan：',
		'order_base_buy_number_title'           => 'Jumlah Pembelian：',
		'order_base_returned_quantity_title'    => 'Jumlah Retur：',
		'order_base_user_note_title'            => 'Pesan Pengguna：',
		'order_base_add_time_title'             => 'Waktu Pesan：',
		'order_base_confirm_time_title'         => 'Waktu Konfirmasi：',
		'order_base_pay_time_title'             => 'Waktu Bayar：',
		'order_base_collect_time_title'         => 'Waktu Terima：',
		'order_base_user_comments_time_title'   => 'Waktu Ulasan：',
		'order_base_cancel_time_title'          => 'Waktu Batal：',
		'order_base_close_time_title'           => 'Waktu Tutup：',
		'order_base_price_title'                => 'Total Harga Produk：',
		'order_base_increase_price_title'       => 'Tambahan Biaya：',
		'order_base_preferential_price_title'   => 'Jumlah Diskon：',
		'order_base_refund_price_title'         => 'Jumlah Refund：',
		'order_base_pay_price_title'            => 'Jumlah Bayar：',
		'order_base_take_code_title'            => 'Kode Pengambilan：',
		'order_base_take_code_no_exist_tips'    => 'Kode pengambilan tidak ada, silakan hubungi admin',
		'order_under_line_tips'                 => 'Saat ini menggunakan metode pembayaran offline [ {:payment} ], perlu konfirmasi admin untuk berlaku, jika ingin metode pembayaran lain dapat mengganti pembayaran dan mengulangi.',
		'order_delivery_tips'                   => 'Barang sedang dikemas di gudang, keluar...',
		'order_goods_no_data_tips'              => 'Tidak ada data produk pesanan',
		'order_status_operate_first_tips'       => 'Anda dapat',
		'goods_list_thead_base'                 => 'Info Produk',
		'goods_list_thead_price'                => 'Harga Satuan',
		'goods_list_thead_number'               => 'Jumlah',
		'goods_list_thead_total'                => 'Total',
		// 动态表格
		'form_table'                            => [
			'goods'                 => 'Info Dasar',
			'goods_placeholder'     => 'Masukkan nomor pesanan/nama produk/model',
			'status'                => 'Status Pesanan',
			'pay_status'            => 'Status Pembayaran',
			'total_price'           => 'Total Harga',
			'pay_price'             => 'Jumlah Bayar',
			'price'                 => 'Harga Satuan',
			'order_model'           => 'Mode Pesanan',
			'client_type'           => 'Platform Pesan',
			'address'               => 'Info Alamat',
			'take'                  => 'Info Pengambilan',
			'refund_price'          => 'Jumlah Refund',
			'returned_quantity'     => 'Jumlah Retur',
			'buy_number_count'      => 'Total Pembelian',
			'increase_price'        => 'Tambahan Biaya',
			'preferential_price'    => 'Jumlah Diskon',
			'payment_name'          => 'Metode Pembayaran',
			'user_note'             => 'Info Pesan',
			'extension'             => 'Info Ekstensi',
			'express'               => 'Info Kurir',
			'express_placeholder'   => 'Masukkan nomor resi',
			'is_comments'           => 'Sudah Ulasan',
			'confirm_time'          => 'Waktu Konfirmasi',
			'pay_time'              => 'Waktu Bayar',
			'delivery_time'         => 'Waktu Kirim',
			'collect_time'          => 'Waktu Selesai',
			'cancel_time'           => 'Waktu Batal',
			'close_time'            => 'Waktu Tutup',
			'add_time'              => 'Waktu Buat',
			'upd_time'              => 'Waktu Update',
		],
		// 动态表格统计数据
		'form_table_stats'                      => [
			'total_price'           => 'Total Pesanan',
			'pay_price'             => 'Total Bayar',
			'buy_number_count'      => 'Total Produk',
			'refund_price'          => 'Jumlah Refund',
			'returned_quantity'     => 'Jumlah Retur',
		],
		// 快递表格
		'form_table_express'                    => [
			'name'    => 'Perusahaan Kurir',
			'number'  => 'Nomor Resi',
			'note'    => 'Catatan Pengiriman',
			'time'    => 'Waktu Kirim',
		],
	],

	// 订单售后
	'orderaftersale'    => [
		// 页面公共
		'page_common'       => [
			'refund_reason_empty_tips'          => 'Data alasan refund kosong',
		],
		// 基础
		'base_nav_title'                        => 'After Sales Pesanan',
		'detail_base_nav_title'                 => 'Detail After Sales Pesanan',
		'view_orderaftersale_enter_name'        => 'Lihat Pesanan After Sales',
		'orderaftersale_apply_name'             => 'Ajukan After Sales',
		'operate_delivery_name'                 => 'Retur Segera',
		'goods_list_thead_base'                 => 'Info Produk',
		'goods_list_thead_after_base_title'     => 'Produk After Sales',
		'goods_list_thead_price'                => 'Harga Satuan',
		'goods_list_thead_number'               => 'Jumlah',
		'goods_list_thead_total'                => 'Total',
		'goods_base_price_title'                => 'Total Harga Produk：',
		'goods_base_increase_price_title'       => 'Tambahan Biaya：',
		'goods_base_preferential_price_title'   => 'Jumlah Diskon：',
		'goods_base_refund_price_title'         => 'Jumlah Refund：',
		'goods_base_pay_price_title'            => 'Jumlah Bayar：',
		'goods_base_total_price_title'          => 'Total Harga Pesanan：',
		'base_apply_title'                      => 'Info Pengajuan',
		'goods_after_status_title'              => 'Status After Sales',
		'withdraw_title'                        => 'Batalkan Pengajuan',
		're_apply_title'                        => 'Ajukan Lagi',
		'select_service_type_title'             => 'Pilih Jenis Layanan',
		'goods_pay_price_title'                 => 'Jumlah Bayar Produk：',
		'aftersale_service_title'               => 'Customer Service After Sales',
		'problems_contact_service_tips'         => 'Jika ada masalah silakan hubungi customer service',
		'base_apply_type_title'                 => 'Jenis Refund：',
		'base_apply_status_title'               => 'Status Saat Ini：',
		'base_apply_reason_title'               => 'Alasan Pengajuan：',
		'base_apply_number_title'               => 'Jumlah Retur：',
		'base_apply_price_title'                => 'Jumlah Refund：',
		'base_apply_msg_title'                  => 'Penjelasan Refund：',
		'base_apply_refundment_title'           => 'Metode Refund：',
		'base_apply_refuse_reason_title'        => 'Alasan Penolakan：',
		'base_apply_apply_time_title'           => 'Waktu Pengajuan：',
		'base_apply_confirm_time_title'         => 'Waktu Konfirmasi：',
		'base_apply_delivery_time_title'        => 'Waktu Retur：',
		'base_apply_audit_time_title'           => 'Waktu Audit：',
		'base_apply_cancel_time_title'          => 'Waktu Batal：',
		'base_apply_add_time_title'             => 'Waktu Tambah：',
		'base_apply_upd_time_title'             => 'Waktu Update：',
		'base_item_express_title'               => 'Info Kurir',
		'base_item_express_name'                => 'Kurir：',
		'base_item_express_number'              => 'Nomor：',
		'base_item_express_time'                => 'Waktu：',
		'base_item_voucher_title'               => 'Bukti',
		// 表单
		'form_delivery_title'                   => 'Operasi Retur',
		'form_delivery_address_name'            => 'Alamat Retur',
		// 动态表格
		'form_table'                            => [
			'goods'                 => 'Info Dasar',
			'goods_placeholder'     => 'Masukkan nomor pesanan/nama produk/model',
			'status'                => 'Status',
			'type'                  => 'Jenis Pengajuan',
			'reason'                => 'Alasan',
			'price'                 => 'Jumlah Refund',
			'number'                => 'Jumlah Retur',
			'msg'                   => 'Penjelasan Refund',
			'refundment'            => 'Jenis Refund',
			'express_name'          => 'Perusahaan Kurir',
			'express_number'        => 'Nomor Resi',
			'apply_time'            => 'Waktu Pengajuan',
			'confirm_time'          => 'Waktu Konfirmasi',
			'delivery_time'         => 'Waktu Retur',
			'audit_time'            => 'Waktu Audit',
			'add_time'              => 'Waktu Buat',
			'upd_time'              => 'Waktu Update',
		],
		// 动态表格统计字段
		'form_table_stats'  => [
			'price'   => 'Total Refund',
			'number'  => 'Total Retur',
		],
	],

	// 用户
	'user'              => [
		// 基础
		'base_nav_title'                        => 'Pusat Pengguna',
		'forget_password_base_nav_title'        => 'Pemulihan Password',
		'user_register_base_nav_title'          => 'Pendaftaran Pengguna',
		'user_login_base_nav_title'             => 'Login Pengguna',
		'password_reset_illegal_error_tips'     => 'Sudah login, jika ingin reset password, silakan logout akun saat ini',
		'register_illegal_error_tips'           => 'Sudah login, jika ingin daftar akun baru, silakan logout akun saat ini',
		'login_illegal_error_tips'              => 'Sudah login, jangan login berulang',
		// 页面
		// 登录
		'login_nav_title'                       => 'Selamat Datang Login',
		'login_top_register_tips'               => 'Belum punya akun？',
		'login_close_tips'                      => 'Login sementara ditutup',
		'login_type_username_title'             => 'Akun Password',
		'login_type_mobile_title'               => 'Kode Verifikasi HP',
		'login_type_email_title'                => 'Kode Verifikasi Email',
		'login_ahora_login_title'               => 'Login Sekarang',
		// 注册
		'register_nav_title'                    => 'Selamat Datang Daftar',
		'register_top_login_tips'               => 'Saya sudah daftar, ke',
		'register_close_tips'                   => 'Pendaftaran sementara ditutup',
		'register_type_username_title'          => 'Daftar Akun',
		'register_type_mobile_title'            => 'Daftar HP',
		'register_type_email_title'             => 'Daftar Email',
		'register_ahora_register_title'         => 'Daftar Sekarang',
		// 忘记密码
		'forget_password_nav_title'             => 'Lupa Password',
		'forget_password_reset_title'           => 'Reset Password',
		'forget_password_top_login_tips'        => 'Sudah punya akun？',
		// 表单
		'form_item_agreement'                   => 'Baca dan Setujui',
		'form_item_agreement_message'           => 'Silakan centang setuju perjanjian',
		'form_item_service'                     => '《Perjanjian Layanan》',
		'form_item_privacy'                     => '《Kebijakan Privasi》',
		'form_item_username'                    => 'Nama Pengguna',
		'form_item_username_message'            => 'Gunakan huruf, angka, underscore 2~18 karakter',
		'form_item_password'                    => 'Password Login',
		'form_item_password_placeholder'        => 'Masukkan password login',
		'form_item_password_message'            => 'Format password 6~18 karakter',
		'form_item_mobile'                      => 'Nomor HP',
		'form_item_mobile_placeholder'          => 'Masukkan nomor HP',
		'form_item_mobile_message'              => 'Format nomor HP salah',
		'form_item_email'                       => 'Email',
		'form_item_email_placeholder'           => 'Masukkan email',
		'form_item_email_message'               => 'Format email salah',
		'form_item_account'                     => 'Akun Login',
		'form_item_account_placeholder'         => 'Masukkan username/HP/email',
		'form_item_account_message'             => 'Masukkan akun login',
		'form_item_mobile_email'                => 'HP/Email',
		'form_item_mobile_email_message'        => 'Masukkan format HP/email yang valid',
		// 个人中心
		'base_avatar_title'                     => 'Ubah Avatar',
		'base_personal_title'                   => 'Ubah Profil',
		'base_address_title'                    => 'Alamat Saya',
		'base_message_title'                    => 'Pesan',
		'order_nav_title'                       => 'Pesanan Saya',
		'order_nav_angle_title'                 => 'Lihat Semua Pesanan',
		'various_transaction_title'             => 'Pengingat Transaksi',
		'various_transaction_tips'              => 'Pengingat transaksi dapat membantu Anda memahami status pesanan dan situasi logistik',
		'various_cart_title'                    => 'Keranjang Belanja',
		'various_cart_empty_title'              => 'Keranjang belanja Anda masih kosong',
		'various_cart_tips'                     => 'Masukkan produk yang ingin dibeli ke keranjang, checkout bersama lebih mudah',
		'various_favor_title'                   => 'Favorit Produk',
		'various_favor_empty_title'             => 'Anda belum memfavoritkan produk',
		'various_favor_tips'                    => 'Produk yang difavoritkan akan menampilkan aktivitas promosi dan penurunan harga terbaru',
		'various_browse_title'                  => 'Jejak Saya',
		'various_browse_empty_title'            => 'Riwayat penjelajahan produk Anda kosong',
		'various_browse_tips'                   => 'Ayo ke toko untuk melihat aktivitas promosi',
	],

	// 用户地址
	'useraddress'       => [
		'base_nav_title'                        => 'Alamat Saya',
	],

	// 用户足迹
	'usergoodsbrowse'   => [
		'base_nav_title'                        => 'Jejak Saya',
		// 动态表格统计数据
		'form_table'                            => [
			'goods'                 => 'Info Produk',
			'goods_placeholder'     => 'Masukkan nama produk/deskripsi/info SEO',
			'price'                 => 'Harga Jual',
			'original_price'        => 'Harga Asli',
			'add_time'              => 'Waktu Buat',
		],
	],

	// 用户商品收藏
	'usergoodsfavor'    => [
		'base_nav_title'                        => 'Favorit Produk',
		// 动态表格统计数据
		'form_table'                            => [
			'goods'                 => 'Info Produk',
			'goods_placeholder'     => 'Masukkan nama produk/deskripsi/info SEO',
			'price'                 => 'Harga Jual',
			'original_price'        => 'Harga Asli',
			'add_time'              => 'Waktu Buat',
		],
	],

	// 用户商品评论
	'usergoodscomments' => [
		'base_nav_title'                        => 'Ulasan Produk',
		// 动态表格
		'form_table'                            => [
			'goods'              => 'Info Dasar',
			'goods_placeholder'  => 'Masukkan nama produk/model',
			'business_type'      => 'Jenis Bisnis',
			'content'            => 'Konten Ulasan',
			'images'             => 'Gambar Ulasan',
			'rating'             => 'Rating',
			'reply'              => 'Konten Balasan',
			'is_show'            => 'Tampilkan',
			'is_anonymous'       => 'Anonim',
			'is_reply'           => 'Sudah Dibalas',
			'reply_time_time'    => 'Waktu Balas',
			'add_time_time'      => 'Waktu Buat',
			'upd_time_time'      => 'Waktu Update',
		],
	],

	// 用户积分
	'userintegral'      => [
		'base_nav_title'                        => 'Poin Saya',
		// 页面
		'base_normal_title'                     => 'Normal Tersedia',
		'base_normal_tips'                      => 'Poin yang dapat digunakan secara normal',
		'base_locking_title'                    => 'Saat Ini Terkunci',
		'base_locking_tips'                     => 'Umumnya dalam transaksi poin, transaksi belum selesai, mengunci poin yang sesuai',
		'base_integral_unit'                    => 'poin',
		// 动态表格统计数据
		'form_table'                            => [
			'type'                  => 'Jenis Operasi',
			'operation_integral'    => 'Operasi Poin',
			'original_integral'     => 'Poin Asli',
			'new_integral'          => 'Poin Terbaru',
			'msg'                   => 'Deskripsi',
			'add_time_time'         => 'Waktu',
		],
	],

	// 个人资料
	'personal'          => [
		'base_nav_title'                        => 'Profil Pribadi',
		'edit_base_nav_title'                   => 'Edit Profil Pribadi',
		'form_item_nickname'                    => 'Nama Panggilan',
		'form_item_nickname_message'            => 'Nama panggilan 2~16 karakter',
		'form_item_birthday'                    => 'Tanggal Lahir',
		'form_item_birthday_message'            => 'Format tanggal lahir salah',
		'form_item_province'                    => 'Provinsi',
		'form_item_province_message'            => 'Provinsi maksimal 30 karakter',
		'form_item_city'                        => 'Kota',
		'form_item_city_message'                => 'Kota maksimal 30 karakter',
		'form_item_county'                      => 'Kabupaten/Kecamatan',
		'form_item_county_message'              => 'Kabupaten/Kecamatan maksimal 30 karakter',
		'form_item_address'                     => 'Alamat Detail',
		'form_item_address_message'             => 'Alamat detail 2~30 karakter',
	],

	// 消息管理
	'message'            => [
		// 基础
		'base_nav_title'                        => 'Pesan Saya',
		// 动态表格
		'form_table'                => [
			'type'                  => 'Jenis Pesan',
			'business_type'         => 'Jenis Bisnis',
			'title'                 => 'Judul',
			'detail'                => 'Detail',
			'is_read'               => 'Status',
			'add_time_time'         => 'Waktu',
		],
	],

	// 安全
	'safety'            => [
		// 基础
		'base_nav_title'                        => 'Pengaturan Keamanan',
		'password_update_base_nav_title'        => 'Ubah Password Login - Pengaturan Keamanan',
		'mobile_update_base_nav_title'          => 'Ubah Nomor HP - Pengaturan Keamanan',
		'email_update_base_nav_title'           => 'Ubah Email - Pengaturan Keamanan',
		'logout_base_nav_title'                 => 'Hapus Akun - Pengaturan Keamanan',
		'original_account_check_error_tips'     => 'Verifikasi akun asli gagal',
		// 页面
		'logout_title'                          => 'Hapus Akun',
		'logout_confirm_title'                  => 'Konfirmasi Hapus',
		'logout_confirm_tips'                   => 'Akun yang dihapus tidak dapat dipulihkan, yakin ingin melanjutkan?',
		'email_title'                           => 'Verifikasi Email Asli',
		'email_new_title'                       => 'Verifikasi Email Baru',
		'mobile_title'                          => 'Verifikasi Nomor HP Asli',
		'mobile_new_title'                      => 'Verifikasi Nomor HP Baru',
		'login_password_title'                  => 'Ubah Password Login',
	],
]; ?>