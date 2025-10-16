<?php

namespace Database\Seeders;

use App\Enums\Setting\SettingGroup;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Enums\Setting\SettingTypeInput;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //
        DB::table('settings')->truncate();
        DB::table('settings')->insert([
            [
                'setting_key' => 'light_site_logo',
                'setting_name' => 'Light Logo:',
                'plain_value' => '/userfiles/1/images/LOGO%20TIN%20PHAT%202022%20-%20FA-01_168196256769.png',
                'type_input' => SettingTypeInput::Image,
                'group' => SettingGroup::General
            ],
            [
                'setting_key' => 'site_logo',
                'setting_name' => 'Dark Logo:',
                'plain_value' => '/userfiles/1/images/LOGO%20TIN%20PHAT%202022%20-%20FA-01_168196256769.png',
                'type_input' => SettingTypeInput::Image,
                'group' => SettingGroup::General
            ],
            [
                'setting_key' => 'site_icon',
                'setting_name' => 'Logo:',
                'plain_value' => '/userfiles/1/images/LOGO%20TIN%20PHAT%202022%20-%20FA-01_168196256769.png',
                'type_input' => SettingTypeInput::Image,
                'group' => SettingGroup::General
            ],
            [
                'setting_key' => 'email',
                'setting_name' => 'Email',
                'plain_value' => 'congty@ototinphat.com',
                'type_input' => SettingTypeInput::Email,
                'group' => 1
            ],
            [
                'setting_key' => 'phone',
                'setting_name' => 'Số điện thoại',
                'plain_value' => '02743617997',
                'type_input' => SettingTypeInput::Phone,
                'group' => 1
            ],
            [
                'setting_key' => 'zalo',
                'setting_name' => 'Zalo',
                'plain_value' => '0999999999',
                'type_input' => SettingTypeInput::Phone,
                'group' => 1
            ],
            [
                'setting_key' => 'fax',
                'setting_name' => 'Fax',
                'plain_value' => '0999999999',
                'type_input' => SettingTypeInput::Text,
                'group' => 1
            ],
            [
                'setting_key' => 'address',
                'setting_name' => 'Địa chỉ',
                'plain_value' => '45 Đường số 1, KDC Melosa, KP. 11, P. Long Trường, TP. Hồ Chí Minh',
                'type_input' => SettingTypeInput::Text,
                'group' => 1
            ],
            [
                'setting_key' => 'website',
                'setting_name' => 'Website',
                'plain_value' => 'https://ototinphat.com',
                'type_input' => SettingTypeInput::Text,
                'group' => 1
            ],
            [
                'setting_key' => 'show_room_1',
                'setting_name' => 'Show Room 1',
                'plain_value' => '45 Đường số 1, KDC Melosa, KP. 11, P. Long Trường, TP. Hồ Chí Minh',
                'type_input' => SettingTypeInput::Text,
                'group' => 1
            ],
            [
                'setting_key' => 'show_room_2',
                'setting_name' => 'Show Room 2',
                'plain_value' => 'Số 232, Đường ĐT 743A , P. Đông Hòa, TP. Hồ Chí Minh',
                'type_input' => SettingTypeInput::Text,
                'group' => 1
            ],
            [
                'setting_key' => 'about_us',
                'setting_name' => 'Về chúng tôi',
                'plain_value' => 'Chúng tôi là một công ty thương mại bán lẻ ô tô và phụ tùng ô tô. Chúng tôi cung cấp các dịch vụ bán lẻ ô tô và phụ tùng ô tô.',
                'type_input' => SettingTypeInput::Ckeditor,
                'group' => 1
            ],
            [
                'setting_key' => 'policy',
                'setting_name' => 'Chính sách',
                'plain_value' => 'Chúng tôi cung cấp các dịch vụ bán lẻ ô tô và phụ tùng ô tô.',
                'type_input' => SettingTypeInput::Ckeditor,
                'group' => 1
            ],

            //theme cms
            [
                'setting_key' => 'bg_color',
                'setting_name' => 'Màu nền chung:',
                'plain_value' => '#ffffff',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'top_sidebar_text_color',
                'setting_name' => 'Màu chữ top sidebar:',
                'plain_value' => '#000000',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'top_sidebar_bg_color_1',
                'setting_name' => 'Màu top sidebar 1:',
                'plain_value' => '#e8edf1',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'top_sidebar_bg_color_2',
                'setting_name' => 'Màu top sidebar 2:',
                'plain_value' => '#ffd166',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'left_sidebar_text_color',
                'setting_name' => 'Màu chữ left sidebar:',
                'plain_value' => '#ffffff',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'left_sidebar_selected_color',
                'setting_name' => 'Màu left sidebar khi được chọn:',
                'plain_value' => '#B8E4E4',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'left_sidebar_selected_text_color',
                'setting_name' => 'Màu chữ left sidebar khi được chọn:',
                'plain_value' => '#383838',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'left_sidebar_bg_color_1',
                'setting_name' => 'Màu left sidebar 1:',
                'plain_value' => '#141618',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'left_sidebar_bg_color_2',
                'setting_name' => 'Màu left sidebar 2:',
                'plain_value' => '#0c367a',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'breadcrumbs_text_color',
                'setting_name' => 'Màu chữ breadcrumbs:',
                'plain_value' => '#ffffff',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'breadcrumbs_bg_color_1',
                'setting_name' => 'Màu breadcrumbs 1:',
                'plain_value' => '#141618',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
            [
                'setting_key' => 'breadcrumbs_bg_color_2',
                'setting_name' => 'Màu breadcrumbs 2:',
                'plain_value' => '#0c367a',
                'type_input' => SettingTypeInput::Color,
                'group' => SettingGroup::CMSTheme
            ],
        ]);
    }
}
