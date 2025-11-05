<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Load required helpers, libraries, models
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('session', 'form_validation', 'email'));
        $this->load->model('User_model');
    }

    // -------------------- REGISTER --------------------
    public function index()
    {
        $this->load->view('register');
    }

    public function login_index()
    {
        $this->load->view('login');
    }

    public function register() 
    {
        $this->form_validation->set_rules('username', 'Username', 'required|is_unique[users.username]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() == FALSE) 
        {
            $response['message'] 	= $this->form_validation->error_array();
            $response['status']     = FALSE;
            echo json_encode($response);
            exit;	
        } 
        else 
        {
            $data = array(
                'username' => $this->input->post('username', true),
                'email' => $this->input->post('email', true),
                'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT)
            );

            $user_id = $this->User_model->insert_user($data);
            
            if ($user_id) 
            {
                $otp = rand(100000, 999999);
                $this->User_model->save_otp($user_id, $otp);

                // Send OTP email
                $this->_send_otp_email($data['email'], $otp);

                $response['status']     = TRUE;
                $response['user_id']    = $user_id;
                $response['message']    = "Registration successful! Please verify OTP.";
                echo json_encode($response);
                exit;	
            }
        }
    }

    // -------------------- LOGIN --------------------
    public function login_check() 
    {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');

        if ($this->form_validation->run() == FALSE) 
        {
            $response['message'] 	= $this->form_validation->error_array();
            $response['status']     = FALSE;
            echo json_encode($response);
            exit;	
        } 
        else 
        {
            $email      = $this->input->post('email', true);
            $password   = $this->input->post('password', true);
            $user       = $this->User_model->get_user_by_email($email);

            if ($user && password_verify($password, $user->password)) 
            {
                // Generate OTP
                $otp = rand(100000, 999999);
                $this->User_model->save_otp($user->id, $otp);
                $this->_send_otp_email($user->email, $otp);
                $this->session->set_userdata('temp_user_id', $user->id);

                $response['status']     = TRUE;
                $response['user_id']    = $user->id;
                $response['message']    = "Login successful! Please verify OTP.";
                
            } 
            else 
            {

                $response['status']     = FALSE;
                $response['message']    = "Invalid email or password";
            }

            echo json_encode($response);
            exit;
        }

        	
    }

    // -------------------- VERIFY OTP --------------------
    public function verify_otp() 
    {
        $user_id = $this->input->post('user_id');

        if (!$user_id)
        {
            $response['message'] 	= "User ID is missing.";
            $response['status']     = FALSE;
            echo json_encode($response);
            exit;	 
        } 

        $this->form_validation->set_rules('otp', 'OTP', 'required|numeric');

        if ($this->form_validation->run() == FALSE) 
        {
            $response['message'] 	= $this->form_validation->error_array();
            $response['status']     = FALSE;
        } 
        else 
        {
            $otp    = $this->input->post('otp', true);
            $user   = $this->User_model->get_user($user_id);

            if ($user && $user->otp_code == $otp && strtotime($user->otp_expiry) >= time()) 
            {
                $this->session->set_userdata('user_id', $user->id);
                $this->User_model->clear_otp($user->id);
                $response['message'] 	    = "OTP valid, Register success";
                $response['status']         = True;  
                $response['redirect_url']   = base_url('login');
            } 
            else 
            {
                $response['message']['otp'] = "Invalid or expired OTP ";
                $response['status']         = FALSE;
            }
        }

        echo json_encode($response);
        exit;	
    }

    public function verify_login_otp() 
    {
        $user_id = $this->input->post('user_id');

        if (!$user_id)
        {
            $response['message'] 	= "User ID is missing.";
            $response['status']     = FALSE;
            echo json_encode($response);
            exit;	 
        } 

        $this->form_validation->set_rules('otp', 'OTP', 'required|numeric');

        if ($this->form_validation->run() == FALSE) 
        {
            $response['message'] 	= $this->form_validation->error_array();
            $response['status']     = FALSE;
        } 
        else 
        {
            $otp    = $this->input->post('otp', true);
            $user   = $this->User_model->get_user($user_id);

            if ($user && $user->otp_code == $otp && strtotime($user->otp_expiry) >= time()) 
            {
                $this->session->set_userdata([
                    'user_id' => $user->id,
                    'email'   => $user->email,
                    'name'    => $user->username
                ]);

                $this->User_model->clear_otp($user->id);
                $response['message'] 	    = "OTP valid, login success";
                $response['status']         = True;  
                $response['redirect_url']   = base_url('dashboard');
            } 
            else 
            {
                $response['message']['otp'] = "Invalid or expired OTP ";
                $response['status']         = FALSE;
            }
        }

        echo json_encode($response);
        exit;	
    }

    // -------------------- LOGOUT --------------------
    public function logout() {
        $this->session->unset_userdata('user_id');
        $this->session->sess_destroy();
        $response['status'] = true;
        echo json_encode($response);
    }

    // -------------------- PRIVATE FUNCTION TO SEND OTP EMAIL --------------------
    private function _send_otp_email($email, $otp) {
        // Fetch email settings from DB if needed
    
        $config = array(
            'protocol'    => 'smtp',
            'smtp_host'   => 'smtp.gmail.com',
            'smtp_port'   => 587,
            'smtp_user'   => 'tinolinjeba@gmail.com',
            'smtp_pass'   => 'gltk mhvt apxv bswl', // 16-char App password
            'mailtype'    => 'html',
            'charset'     => 'utf-8',
            'newline'     => "\r\n",
            'smtp_crypto' => 'tls', // IMPORTANT: forces STARTTLS
        );

        $this->email->initialize($config);

        $this->email->from('tinolinjeba@gmail.com', 'My App');
        $this->email->to($email);
        $this->email->subject('Your OTP Code');
        $this->email->message('Your OTP code is: <b>'.$otp.'</b>. It is valid for 5 minutes.');
        
        if(!$this->email->send()){
            echo $this->email->print_debugger();
            die;
        }

        return $this->email->send();
    }
}
