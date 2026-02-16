<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Registrations</title>
    <style>
        @page{
            size: A4 portrait;
            margin: 0px !important;
            padding: 0px !important;
        }

        html, body{
            margin: 0;
            padding: 0;
        }

        .top {
            width: 100%;
            margin: auto;
        }

        .certificate-box {
            width: 580px;
            margin: 40px auto;
            padding: 60px 80px;
            border: 10px double #D4AF37;
            border-radius: 25px;
            background: radial-gradient(circle at top left, #FFF8E7, #ECD9B0);
            font-family: 'Garamond', 'Times New Roman', serif;
            box-shadow: 0 0 40px rgba(0,0,0,0.3);
            position: relative;
            height: 235mm;
            box-sizing: border-box;
            overflow: hidden; 
        }

        .cert-title td {
            font-size: 50px !important;
            font-weight: bold;
            color: #000000;
            letter-spacing: 5px;
            text-shadow: 2px 2px #aaa;
            text-align: center;
            white-space: nowrap;
        }

        .cert-title{
            margin-bottom: 10px;
        }

        .certificate-box table{
            border-collapse: collapse;
        }

        .certificate-box table td {
            color: #333;
            font-size: 16px;
            padding: 6px 0;
        }

        .cert-name td {
            font-size: 36px !important;
            font-weight: bold;
            color: #4B0082;
            border-bottom: 3px solid #8B0000;
            padding: 15px 0;
        }

        .certificate-box table td strong {
            color: #8B0000;
            font-style: italic;
            font-size: 28px;
            text-shadow: 1px 1px #ccc;
        }

        .content{
            display: flex;
            flex-direction: column;
            align-items: center;
            width: 100%;
            padding-top: 100px;
        }

        .cert-footer {
            margin-top: 50px;
            display: flex;
            justify-content: space-between;
            align-items: flex-end;
            font-size: 16px;
            width: 100%;
            color: #333;
            gap: 10px;
        }

        .qr { 
            width: 100px; 
        }

        .right { 
            text-align: right;
            padding-top: 100px; 
        }

    </style>
</head>

<body>
<div class="certificate-box">

    <div class="text-end" align="right">
        <?php echo $this->Html->image('../img/sijil/certs.png', ['width' => '100px', 'fullBase' => true]) ?>
    </div>

    <div class="content">

        <table width="100%" class="cert-title">
            <tr>
                <td class="text-center" style="font-size: 40px;">
                    <b>SIJIL PENGHARGAAN</b>
                </td>
            </tr>
        </table>

        <table width="100%">
            <tr>
                <td class="text-center" style="font-size: 15px; text-align:center;">
                    dengan ini merakamkan penghargaan dan ucapan terima kasih kepada
                </td>
            </tr>
        </table>

        <table width="100%" class="cert-name">
            <tr>
                <td style="text-align: center;">
                    <strong><?= h($registration->participant->name) ?></strong>
                </td>
            </tr>
        </table>

        <table width="100%">
            <tr>
                <td class="text-center" style="font-size: 15px; text-align:center;">
                    yang telah menyumbang sebagai
                </td>
            </tr>
        </table>

        <table width="100%">
            <tr>
                <td class="text-center" style="font-size: 15px; text-align:center;">
                    <strong><?= h($registration->type) ?></strong>
                </td>
            </tr>
        </table>

        <table width="100%">
            <tr>
                <td class="text-center" style="font-size: 15px; text-align:center;">
                    di
                </td>
            </tr>
        </table>

        <table width="100%">
            <tr>
                <td class="text-center" style="font-size: 20px; text-align:center;">
                    <strong><?= h($registration->event->name) ?></strong>
                </td>
            </tr>
        </table>

        <div class="cert-footer">

            <div style="text-align: left;">
                Tarikh<br>
                <?= h($registration->registered_date) ?>
            </div>

            <div style="text-align: right;">
                <span style="display: inline-block; width: 150px; border-bottom: 1px solid #000;"></span><br>
                Penyelaras Program
            </div>

            <div class="right">
                <img
                    src="http://localhost/cert/js/qr-pdf/qrcode.php?s=qrh&d=<?= urlencode((string)$this->request->getUri()) ?>"
                    class="qr"
                    alt="QR"
                />
            </div>

        </div>

    </div>

</div>
</body>
</html>
