<?php
    if (!isset($showTopMessage) || $showTopMessage == false) return;
    if (!isset($topMessage) || $topMessage == false) return;
?><div class="col-md-12">
    <div class="warning" style="text-align: center;font-weight: 700;background: transparent;color: #676a71;">
        <style type="text/css">
            .content-wrapper{
                margin-top: 70px;
            }
        </style>
        <p style="background: yellow;">
            <i class="fa fa-bullhorn"></i><?php echo $topMessage; ?>
        </p>
    </div>
</div>