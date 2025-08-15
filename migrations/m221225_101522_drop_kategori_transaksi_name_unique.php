<?php

use yii\db\Migration;

/**
 * Class m221225_101522_drop_kategori_transaksi_name_unique
 */
class m221225_101522_drop_kategori_transaksi_name_unique extends Migration
{
    /**
     * {@inheritdoc}
     */
    public function safeUp()
    {
        $this->alterColumn('kategori_transaksi', 'name', $this->char(200)->notNull());
        $this->dropIndex('name', 'kategori_transaksi');
    }

    /**
     * {@inheritdoc}
     */
    public function safeDown()
    {
        echo "m221225_101522_drop_kategori_transaksi_name_unique cannot be reverted.\n";

        return false;
    }

    /*
    // Use up()/down() to run migration code without a transaction.
    public function up()
    {

    }

    public function down()
    {
        echo "m221225_101522_drop_kategori_transaksi_name_unique cannot be reverted.\n";

        return false;
    }
    */
}
