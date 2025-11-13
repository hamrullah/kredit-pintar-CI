<?php

function is_logged_in()
{
    $ci = get_instance();
    if (!$ci->session->userdata('role') || $ci->session->userdata('userid') == "") {
        redirect('Login');
    } else {
        $role_id = $ci->session->userdata('role');
        $menu = $ci->uri->segment(1);
        $roleId = $ci->db->get_where('ms_role', ['role' => $role_id])->row_array();
        $role_id_new = $roleId['id'];

        $queryMenu = $ci->db->get_where('ms_module', ['module_url' => $menu])->row_array();
        $menu_id = $queryMenu['id'];

        $userAccess = $ci->db->get_where('ms_module_link', [
            'role_id' => $role_id_new,
            'module_id' => $menu_id,
            'status' => 1
        ]);

        if ($userAccess->num_rows() < 1) {
            redirect('Blocked');
        }
    }
}
