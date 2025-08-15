<?php

if(!isset($id_date_mulai)){
    $id_date_mulai = 'date_mulai';
}
if(!isset($id_date_sampai)){
    $id_date_sampai = 'date_sampai';
}

$js = <<<JS


    const pilih_periode = document.getElementById("pilih_periode")
    const date_mulai = $("#{$id_date_mulai}-kvdate")
    const date_sampai = $("#{$id_date_sampai}-kvdate")

    function getMonday(d) {
        d = new Date(d);
        var day = d.getDay(),
            diff = d.getDate() - day + (day === 0 ? -6:1); // adjust when day is sunday
        return new Date(d.setDate(diff));
    }

    function formatDate(d){
        return d.getFullYear()+'-'+(d.getMonth()+1).toString().padStart(2, "0")+'-'+d.getDate().toString().padStart(2, "0")
    }

    pilih_periode.addEventListener("change", ()=>{
        const today = new Date();
        switch (pilih_periode.value){
            case "1_minggu_terakhir":
                date_mulai.kvDatepicker('update', new Date(Date.now() - 7 * 24 * 60 * 60 * 1000))
                date_sampai.kvDatepicker('update', new Date(Date.now()))
                break;
            case "minggu_ini":
                date_mulai.kvDatepicker('update', getMonday(new Date()))
                date_sampai.kvDatepicker('update', new Date(Date.now()))
                break;
            case "14_hari_terakhir":
                date_mulai.kvDatepicker('update', new Date(Date.now() - 14 * 24 * 60 * 60 * 1000))
                date_sampai.kvDatepicker('update', new Date(Date.now()))
                break;
            case "30_hari_terakhir":
                date_mulai.kvDatepicker('update', new Date(Date.now() - 30 * 24 * 60 * 60 * 1000))
                date_sampai.kvDatepicker('update', new Date(Date.now()))
                break;
            case "bulan_ini":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), today.getMonth(), 1))
                date_sampai.kvDatepicker('update', new Date(today.getFullYear(), today.getMonth() + 1, 0))
                break;
            case "3_bulan_terakhir":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), today.getMonth()-3, today.getDate()))
                date_sampai.kvDatepicker('update', today)
                break;
            case "6_bulan_terakhir":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), today.getMonth()-6, today.getDate()))
                date_sampai.kvDatepicker('update', today)
                break;
            case "12_bulan_terakhir":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), today.getMonth()-12, today.getDate()))
                date_sampai.kvDatepicker('update', today)
                break;
            case "q1_tahun_ini":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), 0, 1))
                date_sampai.kvDatepicker('update', new Date(today.getFullYear(), 3, 0))
                break;
            case "q2_tahun_ini":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), 3, 1))
                date_sampai.kvDatepicker('update', new Date(today.getFullYear(), 6, 0))
                break;
            case "q3_tahun_ini":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), 6, 1))
                date_sampai.kvDatepicker('update', new Date(today.getFullYear(), 9, 0))
                break;
            case "q4_tahun_ini":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), 9, 1))
                date_sampai.kvDatepicker('update', new Date(today.getFullYear(), 12, 0))
                break;
            case "s1_tahun_ini":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), 0, 1))
                date_sampai.kvDatepicker('update', new Date(today.getFullYear(), 6, 0))
                break;
            case "s2_tahun_ini":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), 6, 1))
                date_sampai.kvDatepicker('update', new Date(today.getFullYear(), 12, 0))
                break;
            case "tahun_ini":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear(), 0, 1))
                date_sampai.kvDatepicker('update', new Date(today.getFullYear(), 12, 0))
                break;
            case "tahun_lalu":
                date_mulai.kvDatepicker('update',  new Date(today.getFullYear()-1, 0, 1))
                date_sampai.kvDatepicker('update', new Date(today.getFullYear()-1, 12, 0))
                break;
            case "semua":
                date_mulai.kvDatepicker('update',  new Date(2020, 0, 1))
                date_sampai.kvDatepicker('update', today)
                break;
            default:

        }

    })
JS;

$this->registerJs($js, \yii\web\View::POS_READY, 'pilih_periode_handler')

?>
<div class="form-group mb-3">
    <label for="pilih_periode" class="form-label">Pilih Periode</label>
    <select class="form-select" id="pilih_periode">
        <option value="">- Pilih -</option>
        <option value="1_minggu_terakhir">1 Minggu Terakhir</option>
        <option value="minggu_ini">Minggu Ini</option>
        <option value="14_hari_terakhir">14 Hari Terakhir</option>
        <option value="30_hari_terakhir">30 Hari Terakhir</option>
        <option value="bulan_ini">Bulan Ini</option>
        <option value="3_bulan_terakhir">3 Bulan Terakhir</option>
        <option value="6_bulan_terakhir">6 Bulan Terakhir</option>
        <option value="12_bulan_terakhir">12 Bulan Terakhir</option>
        <option value="q1_tahun_ini">Quartal 1 Tahun ini</option>
        <option value="q2_tahun_ini">Quartal 2 Tahun ini</option>
        <option value="q3_tahun_ini">Quartal 3 Tahun ini</option>
        <option value="q4_tahun_ini">Quartal 4 Tahun ini</option>
        <option value="s1_tahun_ini">Semester 1 Tahun ini</option>
        <option value="s2_tahun_ini">Semester 2 Tahun ini</option>
        <option value="tahun_ini">Tahun Ini</option>
        <option value="tahun_lalu">Tahun Lalu</option>
        <option value="semua">Semua</option>
    </select>
</div>