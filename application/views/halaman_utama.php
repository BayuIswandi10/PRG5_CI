<?php
    defined('BASEPATH') OR exit('No direct script access allowed');
    ?><!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width-device-width, initial-scale=1.0">
        <title>Halaman Utama</title>
    </head>
    <body>
        <h2>INPUT BIODATA</h2>
        <pre>
            <?php echo validation_errors()?>
            <?php echo form_open('Hallo/kirim_data')?>
            Nama        : <input type="text" name="txtnama" placeholder="Input nama anda"></input>
            <br>
            Alamat      : <textarea name="txtalamat"></textarea>
            <br>
            No. HP      : <input type="text" name="txtnohp" placeholder="Input nama anda"></input>
            <br>
            <button type="submit">Kirim</button>    <button type="reset">Batal</button>
            <?php echo form_close()?>
        </pre>
    </body>
</html>