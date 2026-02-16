<?php
/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\Event $event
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
            <?= $this->Html->link(__('List Events'), ['action' => 'index'], ['class' => 'dropdown-item', 'escapeTitle' => false]) ?>
				</div>
		</div>
    </div>
</div>
<div class="line mb-4"></div>
<!--/Header-->

<div class="card rounded-0 mb-3 bg-body-tertiary border-0 shadow">
    <div class="card-body text-body-secondary">
            <?= $this->Form->create($event) ?>
            <fieldset>
                <div class ="card-title mb-0 mt-3">Add Events</div>
				<div class ="tricolor_line mb-3"></div>
                
                    <?php echo $this->Form->control('name'); ?>
                    <?php echo $this->Form->control('type'); ?>
                    <?php echo $this->Form->control('location'); ?>
                    <?php echo $this->Form->control('date'); ?>
                    <?php echo $this->Form->control('start_time'); ?>
                    <?php echo $this->Form->control('end_time'); ?>
                    <?php echo $this->Form->control('status', ['class' => 'form-select','empty' => 'Select availability', 'options' => 
                    ['Available' => 'Available',
                    'Completed' => 'Completed',
                    'Cancelled' => 'Cancelled',
                    'On Hold' => 'On Hold']]); ?>
               
            </fieldset>
				<div class="text-end">
				  <?= $this->Form->button('Reset', ['type' => 'reset', 'class' => 'btn btn-outline-warning']); ?>
				  <?= $this->Form->button(__('Submit'),['type' => 'submit', 'class' => 'btn btn-outline-primary']) ?>
                </div>
        <?= $this->Form->end() ?>
    </div>
</div>