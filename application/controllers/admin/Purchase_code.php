<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Purchase_code extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'language', 'timezone_helper']);
        $this->load->model('Setting_model');

        // if (!has_permissions('read', 'contact_us')) {
        //     $this->session->set_flashdata('authorize_flag', PERMISSION_ERROR_MSG);
        //     redirect('admin/home', 'refresh');
        // }
    }

    public function index()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            $this->data['main_page'] = FORMS . 'purchase-code';
            $settings = get_settings('system_settings', true);
            $this->data['title'] = 'System Regsitration | Purchase Code Validation | ' . $settings['app_name'];
            $this->data['meta_description'] = 'System Regsitration | Purchase Code Validation |  | ' . $settings['app_name'];
            $this->data['doctor_brown'] = get_settings('doctor_brown');


            $this->load->view('admin/template', $this->data);
            
        } else {
            redirect('admin/login', 'refresh');
        }
    }

    // public function validator()
    // {
    //     if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
    //         $this->form_validation->set_rules('purchase_code', 'Purchase Code', 'trim|required|xss_clean');
    //         // if (!$this->form_validation->run()) {
    //         //     $this->response['error'] = true;
    //         //     $this->response['csrfName'] = $this->security->get_csrf_token_name();
    //         //     $this->response['csrfHash'] = $this->security->get_csrf_hash();
    //         //     $this->response['messages'] = array(
    //         //         'purchase_code' => form_error('purchase_code'),
    //         //     );
    //         //     print_r(json_encode($this->response));
    //         // } else {
    //         //     $purchase_code = $this->input->post("purchase_code", true);
    //         //     $url = "https://wrteam.in/validator/home/validator_new?purchase_code=$purchase_code&domain_url=" . base_url() . "&item_id=" . ASHTANGA;
    //         //     $result = curl($url);
             
    //         //     if (isset($result['body']) && !empty($result['body'])) {

    //         //         if (isset($result['body']['error']) && $result['body']['error'] == 0) {

    //         //             $doctor_brown = get_settings('doctor_brown');
    //         //             if (empty($doctor_brown)) {
    //         //                 $doctor_brown['code_bravo'] = $result["body"]["purchase_code"];
    //         //                 $doctor_brown['time_check'] = $result["body"]["token"];
    //         //                 $doctor_brown['code_adam'] = $result["body"]["username"];
    //         //                 $doctor_brown['dr_firestone'] = $result["body"]["item_id"];

    //         //                 $data['variable'] = "doctor_brown";
    //         //                 $data['value'] = json_encode($doctor_brown);
    //         //                 insert_details($data, 'settings');
    //         //             }
    //         //             $this->response['error'] = false;
    //         //             $this->response['csrfName'] = $this->security->get_csrf_token_name();
    //         //             $this->response['csrfHash'] = $this->security->get_csrf_hash();
    //         //             $this->response['message'] = $result['body']['message'];
    //         //             print_r(json_encode($this->response));
    //         //         } else {
    //         //             $this->response['error'] = true;
    //         //             $this->response['csrfName'] = $this->security->get_csrf_token_name();
    //         //             $this->response['csrfHash'] = $this->security->get_csrf_hash();
    //         //             $this->response['message'] = $result['body']['message'];
    //         //             print_r(json_encode($this->response));
    //         //         }
    //         //     } else {
    //         //         $this->response['error'] = true;
    //         //         $this->response['csrfName'] = $this->security->get_csrf_token_name();
    //         //         $this->response['csrfHash'] = $this->security->get_csrf_hash();
    //         //         $this->response['message'] = "Somthing Went wrong. Please contact Super admin.";
    //         //         print_r(json_encode($this->response));
    //         //     }
    //         // }

    //         $this->response['error'] = false;
    //         $this->response['message'] = "Purchase code bypassed.";
    //         print_r(json_encode($this->response));
    //         exit;
    //     } else {
    //         redirect('admin/login', 'refresh');
    //     }
    // }

    public function validator()
    {
        if ($this->ion_auth->logged_in() && $this->ion_auth->is_admin()) {
            // keep original validation & remote-check commented for future reference
            // $this->form_validation->set_rules('purchase_code', 'Purchase Code', 'trim|required|xss_clean');
            // if (!$this->form_validation->run()) { ... } else { ... remote curl check ... }

            // Ensure settings exist so other checks don't keep redirecting
            $doctor_brown = get_settings('doctor_brown');
            if (empty($doctor_brown)) {
                $fake = [
                    'code_bravo'   => 'FAKE-CODE-0000',
                    'time_check'   => time(),
                    'code_adam'    => 'local-admin',
                    'dr_firestone' => defined('ASHTANGA') ? ASHTANGA : '0'
                ];

                $data = [
                    'variable' => 'doctor_brown',
                    'value'    => json_encode($fake)
                ];
                // insert_details returns true/false; if it already exists you may want to update instead
                insert_details($data, 'settings');
            }

            // Respond success (same fields the original code sent)
            $this->response['error']    = false;
            $this->response['csrfName'] = $this->security->get_csrf_token_name();
            $this->response['csrfHash'] = $this->security->get_csrf_hash();
            $this->response['message']  = "Purchase code bypassed.";
            print_r(json_encode($this->response));
            exit;
        } else {
            redirect('admin/login', 'refresh');
        }
    }


    public function de_register()
    {

        $this->form_validation->set_rules('purchase_code', 'Purchase Code', 'trim|required|xss_clean');
        if (!$this->form_validation->run()) {
            $this->response['error'] = true;
            $this->response['csrfName'] = $this->security->get_csrf_token_name();
            $this->response['csrfHash'] = $this->security->get_csrf_hash();
            $this->response['message'] = array(
                'purchase_code' => form_error('purchase_code'),
            );
            print_r(json_encode($this->response));
        } else {
            $purchasecode = $this->input->post("purchase_code", true);
            $deregister_data = get_settings('doctor_brown');
            $purchasecode_data = isset($deregister_data) ? json_decode($deregister_data, true) : "";
            $purchasecode_data['domain_url'] = base_url();
            if (!empty($purchasecode_data)) {

                $this->response['error'] = false;
                $this->response['csrfName'] = $this->security->get_csrf_token_name();
                $this->response['csrfHash'] = $this->security->get_csrf_hash();
                $this->response['data'] = $purchasecode_data;
                print_r(json_encode($this->response));
            } else {
                $this->response['error'] = true;
                $this->response['csrfName'] = $this->security->get_csrf_token_name();
                $this->response['csrfHash'] = $this->security->get_csrf_hash();
                $this->response['message'] = "Something went wrong!";
                print_r(json_encode($this->response));
            }

        }

    }

    public function delete_purchasecode_data()
    {
        $this->form_validation->set_rules('de_register_code', 'De-register Code', 'trim|required|xss_clean');
        if (!$this->form_validation->run()) {
            $this->response['error'] = true;
            $this->response['csrfName'] = $this->security->get_csrf_token_name();
            $this->response['csrfHash'] = $this->security->get_csrf_hash();
            $this->response['message'] = array(
                'de_register_code' => form_error('de_register_code'),
            );
            print_r(json_encode($this->response));
        } else {

            if (!empty($_POST['de_register_code'])) {
              
                if (delete_details(['variable' => 'doctor_brown'], 'settings')) {
                    $this->response['error'] = false;
                    $this->response['csrfName'] = $this->security->get_csrf_token_name();
                    $this->response['csrfHash'] = $this->security->get_csrf_hash();
                    $this->response['message'] = "Purchase code de-registerd successfully!";
                    print_r(json_encode($this->response));
                } else {
                    $this->response['error'] = true;
                    $this->response['csrfName'] = $this->security->get_csrf_token_name();
                    $this->response['csrfHash'] = $this->security->get_csrf_hash();
                    $this->response['message'] = "Purchase code de-register failed!";
                    print_r(json_encode($this->response));
                }

            } else {
                $this->response['error'] = true;
                $this->response['csrfName'] = $this->security->get_csrf_token_name();
                $this->response['csrfHash'] = $this->security->get_csrf_hash();
                $this->response['message'] = "Something went wrong!";
                print_r(json_encode($this->response));
            }

        }
    }
}


