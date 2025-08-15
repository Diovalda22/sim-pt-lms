<?php

namespace app\controllers;

use app\models\Contact;
use app\models\FakturPembelian;
use app\models\FakturPenjualan;
use app\models\GantiPasswordForm;
use app\models\KategoriTransaksi;
use app\models\Product;
use app\models\Sales;
use app\models\SalesItems;
use app\models\SalesRetur;
use app\models\TransaksiKas;
use Cassandra\Custom;
use DateInterval;
use DatePeriod;
use DateTime;
use Yii;
use yii\filters\AccessControl;
use yii\web\Controller;
use yii\web\Response;
use yii\filters\VerbFilter;
use app\models\LoginForm;
use yii\web\UnauthorizedHttpException;

class SiteController extends Controller
{
    /**
     * {@inheritdoc}
     */
    public function behaviors()
    {
        return [
            'access' => [
                'class' => AccessControl::className(),
                'only' => ['logout', 'index', 'profile', 'ganti-password'],
                'rules' => [
                    [
                        'actions' => ['logout', 'index', 'profile', 'ganti-password'],
                        'allow' => true,
                        'roles' => ['@'],
                    ],
                ],
            ],
            'verbs' => [
                'class' => VerbFilter::className(),
                'actions' => [
                    'logout' => ['post'],
                ],
            ],
        ];
    }

    public function beforeAction($action)
    {
        return parent::beforeAction($action);
    }

    /**
     * {@inheritdoc}
     */
    public function actions()
    {
        return [
            'error' => [
                'class' => 'yii\web\ErrorAction',
            ],
            'captcha' => [
                'class' => 'yii\captcha\CaptchaAction',
                'fixedVerifyCode' => YII_ENV_TEST ? 'testme' : null,
            ],
        ];
    }

    /**
     * Displays homepage.
     *
     * @return string
     */
    public function actionIndex($date = null)
    {
        if ($date == null) {
            $date = date('Y-m-d');
        }

        $date1 = new DateTime($date);
        $date2 = new DateTime(date('Y-m-d', strtotime($date . ' -7 days')));
        $label = [];
        $data = [];


        $period = new DatePeriod(
            $date2,
            new DateInterval('P1D'),
            $date1
        );

        $list_date = [];

        foreach ($period as $value) {
            $list_date[] = $value->format('Y-m-d');;
        }
        $list_date[] = $date1->format('Y-m-d');

        $laba_rugi_hari_ini = 0;
        $pendapatan_hari_ini = 0;
        $pengeluaran_hari_ini = 0;

        $list_pendapatan = [];
        $list_pengeluaran = [];
        $list_laba_rugi = [];

        foreach ($list_date as $dd) {
            $formatted = Yii::$app->formatter->asDate($dd);
            if (!in_array($formatted, $label)) {
                $label[] = $formatted;
            }

            $pendapatan = (float)TransaksiKas::find()
                ->where([
                    'date' => $dd,
                    'type' => TransaksiKas::TYPE_DEBIT,
                    'is_withdraw' => 0,
                    'is_deposit' => 0,
                ])
                ->sum('total');
            $list_pendapatan[] = $pendapatan;


            $pengeluaran = ((float)TransaksiKas::find()
                ->where([
                    'date' => $dd,
                    'type' => TransaksiKas::TYPE_CREDIT,
                    'is_withdraw' => 0,
                    'is_deposit' => 0,
                ])
                ->sum('total'));

            $list_pengeluaran[] = -1 * $pengeluaran;
            $list_laba_rugi[] = ($pendapatan - $pengeluaran);

            if ($dd == $date) {
                $pendapatan_hari_ini = $pendapatan;
                $pengeluaran_hari_ini = $pengeluaran;
                $laba_rugi_hari_ini = $pendapatan - $pengeluaran;
            }
        }
        $data[] = [
            'name' => 'Pendapatan',
            'data' => $list_pendapatan,
            'type' => 'column',
        ];

        $data[] = [
            'name' => 'Pengeluaran',
            'data' => $list_pengeluaran,
            'type' => 'column',
        ];

        $data[] = [
            'name' => 'Laba Rugi',
            'data' => $list_laba_rugi,
            'type' => 'line',
        ];

        $faktur_penjualan_jatuh_tempo = FakturPenjualan::find()
            ->where(['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID])
            ->andWhere('due_date <= NOW()')
            ->orderBy('due_date DESC')
            ->limit(10)
            ->all();

        $faktur_pembelian_jatuh_tempo = FakturPembelian::find()
            ->where(['!=', 'status_payment', FakturPembelian::STATUS_PAYMENT_PAID])
            ->andWhere('due_date <= NOW()')
            ->orderBy('due_date DESC')
            ->limit(10)
            ->all();


        $produk_terlaris = [];
        $query_produk_terlaris = Product::find()
            ->select(['id',
                'sku',
                'name',
                '(SELECT SUM(faktur_penjualan_item.qty) FROM faktur_penjualan_item WHERE product_id = product.id) as jml_penjualan'])
            ->having('jml_penjualan > 0')
            ->limit(10)
            ->all();

        foreach ($query_produk_terlaris as $pr) {
            /* @var $pr Product */
            $produk_terlaris[] = [
                'name' => $pr->sku . ' - ' . $pr->name,
                'y' => (float)$pr->jml_penjualan,
            ];
        }
//
        $piutang_dalam_7hari = (float)FakturPenjualan::find()
            ->where('due_date IS NOT NULL AND due_date < now() + INTERVAL 7 day')
            ->andWhere(['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID])
            ->sum('amount - amount_paid');
        $piutang_dalam_30hari = (float)FakturPenjualan::find()
            ->where('due_date IS NOT NULL AND due_date < now() + INTERVAL 30 day')
            ->andWhere(['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID])
            ->sum('amount - amount_paid');
        $piutang = FakturPenjualan::find()
            ->andWhere(['!=', 'status_payment', FakturPenjualan::STATUS_PAYMENT_PAID])
            ->sum('amount - amount_paid');

        $hutang_dalam_7hari = (float)FakturPembelian::find()
            ->where('due_date IS NOT NULL AND due_date < now() + INTERVAL 7 day')
            ->andWhere(['!=', 'status_payment', FakturPembelian::STATUS_PAYMENT_PAID])
            ->sum('amount - amount_paid');
        $hutang_dalam_30hari = (float)FakturPembelian::find()
            ->where('due_date IS NOT NULL AND due_date < now() + INTERVAL 30 day')
            ->andWhere(['!=', 'status_payment', FakturPembelian::STATUS_PAYMENT_PAID])
            ->sum('amount - amount_paid');
        $hutang = FakturPembelian::find()
            ->andWhere(['!=', 'status_payment', FakturPembelian::STATUS_PAYMENT_PAID])
            ->sum('amount - amount_paid');


        $grafik_sumber_pendapatan_data = [];

        foreach (KategoriTransaksi::find()->where(['type' => KategoriTransaksi::TYPE_PENDAPATAN])->all() as $kat) {
            /* @var $kat KategoriTransaksi */
            $grafik_sumber_pendapatan_data[] = [
                'name' => $kat->name,
                'y' => (float) $kat->getSumTransaksiKas()
            ];
        }
        $grafik_sumber_pendapatan_data[] = [
            'name' => 'Lainnya',
            'y' => (float)TransaksiKas::find()->where('kategori_transaksi_id IS NULL')
                ->andWhere(['type' => TransaksiKas::TYPE_DEBIT])
                ->sum('total')
        ];



        $grafik_sumber_pengeluaran_data = [];

        foreach (KategoriTransaksi::find()->where(['type' => KategoriTransaksi::TYPE_PENGELUARAN])->all() as $kat) {
            /* @var $kat KategoriTransaksi */
            $grafik_sumber_pengeluaran_data[] = [
                'name' => $kat->name,
                'y' => (float) $kat->getSumTransaksiKas()
            ];
        }
        $grafik_sumber_pengeluaran_data[] = [
            'name' => 'Lainnya',
            'y' => (float)TransaksiKas::find()->where('kategori_transaksi_id IS NULL')
                ->andWhere(['type' => TransaksiKas::TYPE_CREDIT])
                ->sum('total')
        ];

        $daftar_customer_terbaik = [];

        $query_customer = Yii::$app->db->createCommand('
            SELECT contact.*, ( SELECT SUM(amount) FROM faktur_penjualan WHERE contact_id = contact.id) as total_penjualan FROM contact WHERE type= :type ORDER BY total_penjualan DESC LIMIT 10
        ', [
            ':type'=>Contact::TYPE_CUSTOMER
        ])->queryAll();
        foreach ($query_customer as $row){
            $daftar_customer_terbaik[] = [
                'id'=>$row['id'],
                'name'=>$row['name'],
                'company'=>$row['company'],
                'city'=>$row['city'],
                'phone'=>$row['phone'],
                'total_penjualan'=>$row['total_penjualan'],
            ];
        }

        $daftar_supplier_terbanyak = [];

        $query_supplier = Yii::$app->db->createCommand('
            SELECT contact.*, ( SELECT SUM(amount) FROM faktur_pembelian WHERE contact_id = contact.id) as total_pembelian FROM contact WHERE type= :type ORDER BY total_pembelian DESC LIMIT 10
        ', [
            ':type'=>Contact::TYPE_VENDOR
        ])->queryAll();
        foreach ($query_supplier as $row){
            $daftar_supplier_terbanyak[] = [
                'id'=>$row['id'],
                'name'=>$row['name'],
                'company'=>$row['company'],
                'city'=>$row['city'],
                'phone'=>$row['phone'],
                'total_pembelian'=>$row['total_pembelian'],
            ];
        }

        return $this->render('index', [
            'date' => $date,
            'pendapatan_hari_ini' => $pendapatan_hari_ini,
            'pengeluaran_hari_ini' => $pengeluaran_hari_ini,
            'laba_rugi_hari_ini' => $laba_rugi_hari_ini,
            'label' => $label,
            'data' => $data,
            'produk_terlaris' => $produk_terlaris,
            'hutang_dalam_7hari' => $hutang_dalam_7hari,
            'hutang_dalam_30hari' => $hutang_dalam_30hari,
            'hutang' => $hutang,
            'piutang_dalam_7hari' => $piutang_dalam_7hari,
            'piutang_dalam_30hari' => $piutang_dalam_30hari,
            'piutang' => $piutang,
            'faktur_penjualan_jatuh_tempo' => $faktur_penjualan_jatuh_tempo,
            'faktur_pembelian_jatuh_tempo' => $faktur_pembelian_jatuh_tempo,
            'grafik_sumber_pendapatan_data' => $grafik_sumber_pendapatan_data,
            'grafik_sumber_pengeluaran_data' => $grafik_sumber_pengeluaran_data,
            'daftar_supplier_terbanyak' => $daftar_supplier_terbanyak,
            'daftar_customer_terbaik' => $daftar_customer_terbaik,
        ]);
    }

    /**
     * Login action.
     *
     * @return Response|string
     */
    public function actionLogin()
    {
        if (!Yii::$app->user->isGuest) {
            return $this->goHome();
        }

        $this->layout = 'auth';

        $model = new LoginForm();
        if ($model->load(Yii::$app->request->post()) && $model->login()) {
            return $this->goBack();
        }

        $model->password = '';
        return $this->render('login', [
            'model' => $model,
        ]);
    }

    /**
     * Logout action.
     *
     * @return Response
     */
    public function actionLogout()
    {
        Yii::$app->user->logout();

        return $this->goHome();
    }

    public function actionProfile()
    {
        $user = Yii::$app->user->identity;

        return $this->render('profile', [
            'user' => $user
        ]);
    }

    public function actionGantiPassword()
    {
        $user = Yii::$app->user->identity;

        $model = new GantiPasswordForm();
        $model->setUser($user);

        if ($this->request->isPost && $model->load($this->request->post()) && $model->validate() && $model->save()) {
            Yii::$app->session->setFlash('success', 'Berhasil menyimpan password baru. Silahkan logout dan login lagi untuk melihat perubahan.');
            return $this->refresh();
        }


        return $this->render('ganti-password', [
            'user' => $user,
            'model' => $model
        ]);
    }
}
