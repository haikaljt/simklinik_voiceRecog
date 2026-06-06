<section id="blog" class="container">
       
        <div class="blog">
            <div class="row">
                 <div class="col-md-12">

<div class="get-started center wow fadeInDown">
<?php
			  if($render->num_rows() > 0)
			  foreach($render->result() as $data)
			  {
			  ?>
                <h2>Resume</h2>
               <!-- <div class="visi"><?= $data->visi;?></div>-->
               
				<?php
				}
				?>
            </div><!--/.get-started-->
<div class="get-started center wow fadeInDown">
<?php
			  if($render->num_rows() > 0)
			  foreach($render->result() as $data)
			  {
			  ?>
                <h2>MISI</h2>
                <div class="misi" ><?= $data->misi;?></div>
                
				<?php
				}
				?>
            </div><!--/.get-started-->
			
	
			      </div><!--/.row-->
        </div>
    </section><!--/#blog-->
			