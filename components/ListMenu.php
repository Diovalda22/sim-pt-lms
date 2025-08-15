<?php

namespace app\components;

use hscstudio\mimin\components\Mimin;
use Yii;

class ListMenu
{
    public static function list()
    {

        $c = Yii::$app->controller->id;
        $a = Yii::$app->controller->action->id;

        $isAdmin = !Yii::$app->user->isGuest && Yii::$app->user->identity->isAdmin();

        return [
            [
                'label' => 'Dashboard',
                'url' => ['/site/index'],
                'visible' => Mimin::checkRoute('/site/index/index'),
                'active' => $c == 'site' && $a == 'index',
                'icon' => 'fa fa-home',
            ],
            '<li class="nav-main-heading">Sales</li>',
            [
                'label' => 'Faktur Penjualan',
                'url' => ['/faktur-penjualan'],
                'visible' => Mimin::checkRoute('/faktur-penjualan/index'),
                'icon' => 'fa fa-cart-shopping',
                'active' => $c == 'faktur-penjualan',
            ],
            [
                'label' => 'Payment',
                'url' => ['/faktur-penjualan-payment'],
                'visible' => Mimin::checkRoute('/faktur-penjualan-payment/index'),
                'active' => $c == 'faktur-penjualan-payment',
                'icon' => 'fa fa-money-bill',
            ],
            [
                'label' => 'Surat Jalan',
                'url' => ['/surat-jalan'],
                'visible' => Mimin::checkRoute('/surat-jalan/index'),
                'active' => $c == 'surat-jalan',
                'icon' => 'fa fa-truck',
            ],
            [
                'label' => 'Customer Retur',
                'url' => ['/customer-retur'],
                'visible' => Mimin::checkRoute('/customer-retur/index'),
                'icon' => 'fa fa-rotate-left',
                'active' => $c == 'sales-retur',
            ],
            '<li class="nav-main-heading">Purchase Order</li>',
            [
                'label' => 'Purchase Order',
                'url' => ['/purchase-order'],
                'visible' => Mimin::checkRoute('/purchase-order/index'),
                'icon' => 'fa fa-file-invoice',
                'active' => $c == 'purchase-order',
            ],
            [
                'label' => 'Faktur Pembelian',
                'url' => ['/faktur-pembelian'],
                'visible' => Mimin::checkRoute('/faktur-pembelian/index'),
                'icon' => 'fa fa-file-invoice',
                'active' => $c == 'faktur-pembelian',
            ],
            [
                'label' => 'Payment',
                'url' => ['/faktur-pembelian-payment'],
                'visible' => Mimin::checkRoute('/faktur-pembelian-payment/index'),
                'icon' => 'fa fa-money-bill',
                'active' => $c == 'faktur-pembelian-payment',
            ],
            [
                'label' => 'Penerimaan Barang',
                'url' => ['/penerimaan-barang'],
                'visible' => Mimin::checkRoute('/penerimaan-barang/index'),
                'icon' => 'fa fa-box',
                'active' => $c == 'penerimaan-barang',
            ],
            [
                'label' => 'Supplier Retur',
                'url' => ['/supplier-retur'],
                'visible' => Mimin::checkRoute('/supplier-retur/index'),
                'icon' => 'fa fa-right-left',
                'active' => $c == 'supplier-retur',
            ],
            '<li class="nav-main-heading">Kas</li>',
            [
                'label' => 'Buku Kas',
                'url' => ['/kas'],
                'visible' => Mimin::checkRoute('/kas/index'),
                'icon' => 'fa fa-cash-register',
                'active' => $c == 'kas',
            ],
            [
                'label' => 'Transaksi Kas',
                'url' => ['/transaksi-kas'],
                'visible' => Mimin::checkRoute('/transaksi-kas/index'),
                'icon' => 'fa fa-wallet',
                'active' => $c == 'transaksi-kas',
            ],
            [
                'label' => 'Kategori Pengeluaran',
                'url' => ['/kategori-pengeluaran'],
                'visible' => Mimin::checkRoute('/kategori-pengeluaran/index'),
                'icon' => 'fa fa-list',
                'active' => $c == 'kategori-pengeluaran',
            ],
            [
                'label' => 'Kategori Pendapatan',
                'url' => ['/kategori-pendapatan'],
                'visible' => Mimin::checkRoute('/kategori-pendapatan/index'),
                'icon' => 'fa fa-list',
                'active' => $c == 'kategori-pendapatan',
            ],
            '<li class="nav-main-heading">Gudang</li>',
            [
                'label' => 'Transaksi Gudang',
                'url' => ['/warehouse-transaction'],
                'visible' => Mimin::checkRoute('/warehouse-transaction/index'),
                'icon' => 'fa fa-boxes-stacked',
                'active' => $c == 'warehouse-transaction',
            ],
            [
                'label' => 'Batch',
                'url' => ['/batch'],
                'visible' => Mimin::checkRoute('/batch/index'),
                'icon' => 'fa fa-boxes-stacked',
                'active' => $c == 'batch',
            ],
            [
                'label' => 'Stock Opname',
                'url' => ['/stock-opname'],
                'visible' => Mimin::checkRoute('/stock-opname/index'),
                'icon' => 'fa fa-list-check',
                'active' => $c == 'stock-opname',
            ],
            '<li class="nav-main-heading">Laporan</li>',
            [
                'label' => 'Laporan',
                'active' => $c == 'laporan',
                'items' => [
                    [
                        'label' => 'Persediaan',
                        'url' => ['/laporan/persediaan'],
                        'active' => $c == 'laporan' && $a == 'persediaan',
                    ],
                    [
                        'label' => 'Product Kadaluarsa',
                        'url' => ['/laporan/product-kadaluarsa'],
                        'active' => $c == 'laporan' && $a == 'product-kadaluarsa',
                    ],
                    [
                        'label' => 'Product Izin Edar Kadaluarsa',
                        'url' => ['/laporan/product-izin-edar-kadaluarsa'],
                        'active' => $c == 'laporan' && $a == 'product-izin-edar-kadaluarsa',
                    ],
                    [
                        'label' => 'Stock Per Product',
                        'url' => ['/laporan/stock-product'],
                        'active' => $c == 'laporan' && $a == 'stock-product',
                    ],
                    [
                        'label' => 'Stock Product Kemenkes',
                        'url' => ['/laporan/stock-product-kemenkes'],
                        'active' => $c == 'laporan' && $a == 'stock-product-kemenkes',
                    ],
                    [
                        'label' => 'Faktur Penjualan',
                        'url' => ['/laporan/faktur-penjualan'],
                        'active' => $c == 'laporan' && $a == 'faktur-penjualan',
                    ],
                    [
                        'label' => 'Faktur Pembelian',
                        'url' => ['/laporan/faktur-pembelian'],
                        'active' => $c == 'laporan' && $a == 'faktur-pembelian',
                    ],
                    [
                        'label' => 'Penjualan',
                        'url' => ['/laporan/penjualan'],
                        'active' => $c == 'laporan' && $a == 'penjualan',
                    ],
                    [
                        'label' => 'Pembelian',
                        'url' => ['/laporan/pembelian'],
                        'active' => $c == 'laporan' && $a == 'pembelian',
                    ],
//                    [
//                        'label' => 'Laba Rugi',
//                        'url' => ['/laporan/laba-rugi'],
//                        'active' => $c == 'laporan' && $a == 'laba-rugi',
//                    ],
                    [
                        'label' => 'Pendapatan',
                        'url' => ['/laporan/pendapatan'],
                        'active' => $c == 'laporan' && $a == 'pendapatan',
                    ],
                    [
                        'label' => 'Pengeluaran',
                        'url' => ['/laporan/pengeluaran'],
                        'active' => $c == 'laporan' && $a == 'pengeluaran',
                    ],
                    [
                        'label' => 'Hutang',
                        'url' => ['/laporan/hutang'],
                        'active' => $c == 'laporan' && $a == 'hutang',
                    ],
                    [
                        'label' => 'Piutang',
                        'url' => ['/laporan/piutang'],
                        'active' => $c == 'laporan' && $a == 'piutang',
                    ],
                    [
                        'label' => 'Customer',
                        'url' => ['/laporan/customer'],
                        'active' => $c == 'laporan' && $a == 'customer',
                    ],
                    [
                        'label' => 'Supplier',
                        'url' => ['/laporan/supplier'],
                        'active' => $c == 'laporan' && $a == 'supplier',
                    ],
                ],
                'visible' => Mimin::checkRoute('/laporan/*'),
                'icon' => 'fa fa-chart-area'
            ],
            '<li class="nav-main-heading">Master Data</li>',
            [

                'label' => 'Master Data',
                'active' => in_array($c, ['gudang', 'lokasi', 'product-category', 'unit', 'product', 'contact', 'setting']),
                'items' => [
                    [
                        'label' => 'Gudang',
                        'url' => ['/gudang'],
                        'visible' => Mimin::checkRoute('/gudang/index'),
                        'active' => $c == 'gudang',
                    ],
                    [
                        'label' => 'Lokasi',
                        'url' => ['/lokasi'],
                        'visible' => Mimin::checkRoute('/gudang/index'),
                        'active' => $c == 'lokasi',
                    ],
                    [
                        'label' => 'Kategori Produk',
                        'url' => ['/product-category'],
                        'visible' => Mimin::checkRoute('/gudang/index'),
                        'active' => $c == 'product-category',
                    ],
                    [
                        'label' => 'Satuan / Unit',
                        'url' => ['/unit'],
                        'visible' => Mimin::checkRoute('/unit/index'),
                        'active' => $c == 'unit',
                    ],
                    [
                        'label' => 'Produk & Layanan',
                        'url' => ['/product'],
                        'visible' => Mimin::checkRoute('/product/index'),
                        'active' => $c == 'product',
                    ],
                    [
                        'label' => 'Kontak',
                        'url' => ['/contact'],
                        'visible' => Mimin::checkRoute('/contact/index'),
                        'active' => $c == 'contact',
                    ],
                    [
                        'label' => 'Jenis Pajak',
                        'url' => ['/jenis-pajak'],
                        'visible' => Mimin::checkRoute('/jenis-pajak/index'),
                        'active' => $c == 'jenis-pajak',
                    ],
                    [
                        'label' => 'User',
                        'url' => ['/user'],
                        'visible' => Mimin::checkRoute('/user/index'),
                        'active' => $c == 'user',
                    ],
                    [
                        'label' => 'Setting',
                        'url' => ['/setting'],
                        'visible' => Mimin::checkRoute('/setting/index'),
                        'active' => $c == 'setting',
                    ],
                ],
            ],
        ];
    }
}