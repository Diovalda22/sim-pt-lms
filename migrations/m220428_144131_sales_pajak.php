<?php

use yii\db\Migration;

/**
 * Class m220428_144131_sales_pajak
 */
class m220428_144131_sales_pajak extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->addColumn('sales', 'potongan', $this->integer());
        $this->addColumn('sales', 'total_sebelum_potongan', $this->decimal(16,2));

        $this->addColumn('sales', 'pajak_jenis', $this->integer());
        $this->addColumn('sales', 'pajak_nilai', $this->decimal(16,2));
        $this->addColumn('sales', 'pajak_total', $this->decimal(16,2));
        $this->addColumn('sales', 'total_sebelum_pajak', $this->decimal(16,2));


        $this->addColumn('purchase_order', 'potongan', $this->integer());
        $this->addColumn('purchase_order', 'total_sebelum_potongan', $this->decimal(16,2));

        $this->addColumn('purchase_order', 'pajak_jenis', $this->integer());
        $this->addColumn('purchase_order', 'pajak_nilai', $this->decimal(16,2));
        $this->addColumn('purchase_order', 'pajak_total', $this->decimal(16,2));
        $this->addColumn('purchase_order', 'total_sebelum_pajak', $this->decimal(16,2));
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m220428_144131_sales_pajak cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m220428_144131_sales_pajak cannot be reverted.\n";

        return false;
    }
    */
}
