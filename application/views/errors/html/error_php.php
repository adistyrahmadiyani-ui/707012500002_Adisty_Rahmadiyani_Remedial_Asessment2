<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div style="border:1px solid #d9534f;background:#f2dede;padding:15px;margin:10px;border-radius:4px;font-family:sans-serif;">
  <h4 style="color:#a94442;margin:0 0 10px">PHP Error</h4>
  <p style="margin:0;color:#a94442;"><b>Severity:</b> <?= $severity ?></p>
  <p style="margin:4px 0;color:#a94442;"><b>Message:</b> <?= $message ?></p>
  <p style="margin:4px 0;color:#a94442;"><b>File:</b> <?= $filepath ?></p>
  <p style="margin:4px 0;color:#a94442;"><b>Line:</b> <?= $line ?></p>
</div>
