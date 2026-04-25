<?php

$json = $_GET["data"];

$data = json_decode($json);
error_log(print_r($data,true));

$txt = "{$data->name} has the phone number {$data->phone}";

$response = array(
  "success" => true,
  "data"    => $txt
);

echo json_encode($response);

?>
