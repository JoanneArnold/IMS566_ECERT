<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Registration $registration
 */
?>
<!--Header-->
<div class="row text-body-secondary">
	<div class="col-10">
		<h1 class="my-0 page_title"><?php echo $title; ?></h1>
		<h6 class="sub_title text-body-secondary"><?php echo $system_name; ?></h6>
	</div>
	<div class="col-2 text-end">
		<div class="dropdown mx-3 mt-2">
			<button class="btn p-0 border-0" type="button" id="orederStatistics" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
			<i class="fa-solid fa-bars text-primary"></i>
			</button>
				<div class="dropdown-menu dropdown-menu-end" aria-labelledby="orederStatistics">
							<li><?= $this->Html->link(__('Edit Registration'), ['action' => 'edit', $registration->id], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				<li><?= $this->Form->postLink(__('Delete Registration'), ['action' => 'delete', $registration->id], ['confirm' => __('Are you sure you want to delete # {0}?', $registration->id), 'class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				<li><hr class="dropdown-divider"></li>
				<li><?= $this->Html->link(__('List Registrations'), ['action' => 'index'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
				<li><?= $this->Html->link(__('New Registration'), ['action' => 'add'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?></li>
							</div>
		</div>
    </div>
</div>
<div class="line mb-4"></div>
<!--/Header-->

<div class="row">
	<div class="col-md-9">
		<div class="card rounded-0 mb-3 bg-body-tertiary border-0 shadow">
			<div class="card-body text-body-secondary">
            <h3><?= h($registration->attendance_id) ?></h3>

    <style>
        .top {
            width: 100%;
            margin: auto; 
            }

        .certificate-box {
            width: 700px;              
            margin: 40px auto;
            padding: 60px 80px;       
            border: 10px double #D4AF37; 
            border-radius: 25px;
            background: radial-gradient(circle at top left, #FFF8E7, #ECD9B0); 
            font-family: 'Garamond', 'Times New Roman', serif;
            box-shadow: 0 0 40px rgba(0,0,0,0.3);
            position: relative;
            }

        .cert-title td {
            font-size: 50px !important;
            font-weight: bold;
            color: #000000;
            letter-spacing: 5px;
            text-shadow: 2px 2px #aaa;
            }

        .certificate-box table td {
            color: #333;
            font-size: 16px;
            margin-top: 15px;
            }   

        .cert-name td {
            font-size: 36px !important;
            font-weight: bold;
            color: #4B0082;
            border-bottom: 3px solid #8B0000;
            padding: 15px 0;
            margin-top: 20px;
            }

        .certificate-box table td strong {
            color: #8B0000;
            font-style: italic;
            font-size: 28px;
            text-shadow: 1px 1px #ccc;
            }

        .cert-footer {
            margin-top: 70px;
            display: flex;
            justify-content: space-between;
            font-size: 16px;
            width: 100%;
            color: #333;
            }

        .cert-footer div span {
            display: inline-block;
            width: 180px;
            border-bottom: 2px solid #8B0000;
            }
    </style>


   <div class="certificate-box">

    <div class="text-end mb-3">
        <?= $this->Html->image('sijil/certs.png', ['width' => '100px']) ?>
    </div>

    <table width="100%" class="cert-title">
        <tr>
            <td class="text-center" style="font-size: 40px;">
                <b>SIJIL PENGHARGAAN</b>
            </td>
        </tr>
    </table>

    <table width="100%">
        <tr>
            <td class="text-center" style="font-size: 15px;">
                dengan ini merakamkan penghargaan dan ucapan terima kasih kepada
            </td><br />
        </tr>
    </table>

    <table width="100%">
    <tr>
        <td style="text-align: center; font-size: 22px;">
            <strong><?= h($registration->participant->name) ?></strong>
        </td>
    </tr>
</table>


    <table width="100%">
        <tr>
            <td class="text-center" style="font-size: 15px;">
                yang telah menyumbang sebagai
            </td>
        </tr>
    </table>

    <table width="100%">
        <tr>
            <td class="text-center" style="font-size: 15px;">
                <strong><?= h($registration->type) ?></strong>
            </td>
        </tr>
    </table>

    <table width="100%">
        <tr>
            <td class="text-center" style="font-size: 15px;">
                di
            </td>
        </tr>
    </table>

    <table width="100%">
        <tr>
            <td class="text-center" style="font-size: 20px;">
                <strong><?= h($registration->event->name) ?></strong>
            </td>
        </tr>
    </table>


    <div class="cert-footer" style="display: flex; justify-content: space-between; margin-top: 50px; width: 100%;">

    <div style="text-align: left;">
        Tarikh<br>
        <?= h($registration->registered_date) ?>
    </div>

    <div style="text-align: center;">
        <span style="display: inline-block; width: 150px; border-bottom: 1px solid #000;"></span><br>
        Penyelaras Program
                    </div>
                </div>   
            </div>
        </div>
    </div>
</table>
		</div>

	<div class="col-md-3">
	  <div class = "card bg-body-tertiary border-0 shadow rounded-0">
        <div class="card-body">

        <div class ="card-title mb-0">Cerificate Data</div>
				<div class ="tricolor_line mb-3"></div>

<table class = "table table-sm table-hover">
<tr>
    <td>Certificate Date</td>
    <td><?= date('M d, Y (h:i A)') ?></td>
</tr>
    <tr>
    <td>Approval Certificate Date</td>
    <td>
        <?= !empty($registration->modified)
            ? h(date('M d, Y (h:i A)', strtotime($registration->modified)))
            : '-' ?>
    </td>
</tr>
<tr>
    <td>Certificate Status</td>
    <td>
        <?php
        $status = $registration->status ?? null;

        $class = match ($status) {
            'Completed'   => 'bg-success',
            'In Progress' => 'bg-warning',
            'Cancelled'   => 'bg-danger',
            default       => 'bg-secondary',
        };
        ?>
        <span class="badge <?= $class ?> text-white px-3 py-2">
            <?= h(ucwords($status)) ?>
        </span>
    </td>
</tr>
</table>

<?php if ($registration->status === 'Completed'): ?>
    <?= $this->Html->link('Download PDF', ['action' => 'pdf', $registration->id], ['class' => 'btn btn-sm btn-outline-primary']) ?>
<?php endif; ?>


        </div>
      </div>
	</div>
</div>




