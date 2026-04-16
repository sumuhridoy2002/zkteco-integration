<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * --------------------------------------------------------------------------
 * ZKTeco Biometric Attendance Receiver
 * --------------------------------------------------------------------------
 * Author       : Ali Azgor Hridoy
 * Git User     : @sumuhridoy2002
 * Project      : MSMLOGISTICS ERP Integration
 * Description  : Handles real-time ADMS push data from MB10-VL device.
 * Captures Attendance Logs and stores them in MySQL.
 * Developed on : 10-April-2026
 * --------------------------------------------------------------------------
 */

class Zkteco extends CI_Controller
{
    public function receiver()
    {
        $method = $this->input->method(TRUE);

        # Handshake: Device availability check
        if ($method === 'GET') {
            echo "OK";
            return;
        }

        # Data Processing: Receiving attendance logs
        if ($method === 'POST') {
            $raw_data = file_get_contents("php:#input");
            
            if (!empty($raw_data)) {
                $rows = explode("\n", $raw_data);
                foreach ($rows as $row) {
                    if (empty(trim($row))) continue;
                    
                    # Parsing tab-separated data
                    $cols = explode("\t", $row);
        
                    # Validate if the row is an attendance log (ID must be numeric)
                    if (count($cols) >= 2 && is_numeric($cols[0])) {
                        $user_id = $cols[0];
                        $check_time = $cols[1];
                        
                        $this->db->insert('attendance', [
                            'user_id'    => $user_id,
                            'check_time' => $check_time,
                            'device_sn'  => $this->input->get('SN')
                        ]);
                    }
                }
                # Mandatory response to acknowledge the device
                echo "OK";
            }
        }
    }
    
    // public function receiver()
    // {
    //     $sn = $this->input->get('SN');
    //     $method = $this->input->method(TRUE);
    //     $log_file = 'zk_test_log.txt';

    //     if ($method === 'GET') {
    //         $msg = "[" . date('Y-m-d H:i:s') . "] Handshake from SN: $sn\n";
    //         file_put_contents($log_file, $msg, FILE_APPEND);
    //         echo "OK";
    //         return;
    //     }

    //     if ($method === 'POST') {
    //         $raw_data = file_get_contents("php://input");
            
    //         if (!empty($raw_data)) {
    //             $content = "[" . date('Y-m-d H:i:s') . "] Data from SN: $sn\n";
    //             $content .= "Payload: " . $raw_data . "\n";
    //             $content .= "-----------------------------------\n";
                
    //             file_put_contents($log_file, $content, FILE_APPEND);
    //             echo "OK";
    //         }
    //     }
    // }
}