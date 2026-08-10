<?php

namespace Database\Seeders;

use App\Models\Church;
use App\Models\Group;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ChurchesSeeder extends Seeder
{
    /**
     * Seeds every Group and Church from LIST_OF_CHURCHES.xlsx, plus one Church Admin
     * login per church. Credentials are also listed in church_logins.xlsx —
     * distribute those to each church and have them change the password on first login.
     */
    public function run(): void
    {
        $data = [
            'Lekki Group' => [
                ['Christ Embassy Lekki', 'christ-embassy-lekki@visiondouble.app', 'CE001@Vd2025!'],
                ['Zonal Foundation School Department', 'zonal-foundation-school@visiondouble.app', 'CE001@Vd2025!'],
            ],
            'Lekki Phase 1 Sub Group' => [
                ['Christ Embassy Admiralty', 'christ-embassy-admiralty@visiondouble.app', 'CE002@Vd2025!'],
                ['Christ Embassy Bde', 'christ-embassy-bde@visiondouble.app', 'CE003@Vd2025!'],
                ['Christ Embassy Spring Church', 'christ-embassy-spring-church@visiondouble.app', 'CE004@Vd2025!'],
                ['Christ Embassy Seaview', 'christ-embassy-seaview@visiondouble.app', 'CE005@Vd2025!'],
            ],
            'Obalende Group' => [
                ['Christ Embassy Obalende 1', 'christ-embassy-obalende-1@visiondouble.app', 'CE006@Vd2025!'],
            ],
            'Lekki Free Trade Zone Group' => [
                ['Christ Embassy Lekki Town', 'christ-embassy-lekki-town@visiondouble.app', 'CE007@Vd2025!'],
                ['Christ Embassy Lekki Town Yoruba Language Church', 'christ-embassy-lekki-town-yoruba-language-church@visiondouble.app', 'CE008@Vd2025!'],
                ['Christ Embassy Limitless Church Orimedu', 'christ-embassy-limitless-church-orimedu@visiondouble.app', 'CE009@Vd2025!'],
                ['Christ Embassy Idiroko', 'christ-embassy-idiroko@visiondouble.app', 'CE010@Vd2025!'],
                ['Christ Embassy Tiye', 'christ-embassy-tiye@visiondouble.app', 'CE011@Vd2025!'],
                ['Christ Embassy Eleko', 'christ-embassy-eleko@visiondouble.app', 'CE012@Vd2025!'],
                ['Christ Embassy Baba Adisa', 'christ-embassy-baba-adisa@visiondouble.app', 'CE013@Vd2025!'],
            ],
            'Chevron Group' => [
                ['Christ Embassy Chevron Extension', 'christ-embassy-chevron-extension@visiondouble.app', 'CE014@Vd2025!'],
                ['Christ Embassy Chevron Church 2 Ikota', 'christ-embassy-chevron-church-2-ikota@visiondouble.app', 'CE015@Vd2025!'],
                ['Christ Embassy Chevron Church 3 New Road', 'christ-embassy-chevron-church-3-new-road@visiondouble.app', 'CE016@Vd2025!'],
                ['Christ Embassy Orchid Road', 'christ-embassy-orchid-road@visiondouble.app', 'CE017@Vd2025!'],
                ['Christ Embassy Agungi', 'christ-embassy-agungi@visiondouble.app', 'CE018@Vd2025!'],
            ],
            'Ikoyi 1 Group' => [
                ['Christ Embassy Ikoyi 1', 'christ-embassy-ikoyi-1@visiondouble.app', 'CE019@Vd2025!'],
                ['Christ Embassy Glover Road', 'christ-embassy-glover-road@visiondouble.app', 'CE020@Vd2025!'],
                ['Christ Embassy Parkview', 'christ-embassy-parkview@visiondouble.app', 'CE021@Vd2025!'],
                ['Christ Embassy Awolowo', 'christ-embassy-awolowo@visiondouble.app', 'CE022@Vd2025!'],
                ['Christ Embassy Ikoyi Church 2', 'christ-embassy-ikoyi-church-2@visiondouble.app', 'CE023@Vd2025!'],
            ],
            'Ikoyi Sub-Group 2' => [
                ['Christ Embassy Awolowo Road Ikoyi 2', 'christ-embassy-awolowo-road-ikoyi-2@visiondouble.app', 'CE024@Vd2025!'],
                ['Christ Embassy Dolphin', 'christ-embassy-dolphin@visiondouble.app', 'CE025@Vd2025!'],
                ['Christ Embassy Ever Increasing Church', 'christ-embassy-ever-increasing-church@visiondouble.app', 'CE026@Vd2025!'],
                ['Christ Embassy Oshodi', 'christ-embassy-oshodi@visiondouble.app', 'CE027@Vd2025!'],
            ],
            'Lagos Island Sub-Group' => [
                ['Christ Embassy Lagos Island', 'christ-embassy-lagos-island@visiondouble.app', 'CE028@Vd2025!'],
                ['Christ Embassy Tinubu Square', 'christ-embassy-tinubu-square@visiondouble.app', 'CE029@Vd2025!'],
                ['Christ Embassy Sura Church', 'christ-embassy-sura-church@visiondouble.app', 'CE030@Vd2025!'],
                ['Christ Embassy Adeniji Adele', 'christ-embassy-adeniji-adele@visiondouble.app', 'CE031@Vd2025!'],
                ['Christ Embassy Pelewura', 'christ-embassy-pelewura@visiondouble.app', 'CE032@Vd2025!'],
            ],
            'Victoria Island Group' => [
                ['CE VI Church 1 - Sunrise Church', 'ce-vi-church-1-sunrise-church@visiondouble.app', 'CE033@Vd2025!'],
                ['CE VI Church 1 - 9Am Morning Service', 'ce-vi-church-1-9am-morning-service@visiondouble.app', 'CE034@Vd2025!'],
                ['CE VI Church 1 - Law School', 'ce-vi-church-1-law-school@visiondouble.app', 'CE035@Vd2025!'],
                ['Christ Embassy VI Church 2', 'christ-embassy-vi-church-2@visiondouble.app', 'CE036@Vd2025!'],
                ['Christ Embassy Saka Tinubu', 'christ-embassy-saka-tinubu@visiondouble.app', 'CE037@Vd2025!'],
                ['Christ Embassy Adetokunbo Ademola', 'christ-embassy-adetokunbo-ademola@visiondouble.app', 'CE038@Vd2025!'],
                ['Christ Embassy Tiamiyu Salvage', 'christ-embassy-tiamiyu-salvage@visiondouble.app', 'CE039@Vd2025!'],
            ],
            'The Islands Sub-Group' => [
                ['Christ Embassy Sagbokoji Island Church', 'christ-embassy-sagbokoji-island-church@visiondouble.app', 'CE040@Vd2025!'],
                ['Christ Embassy Tomaro Island', 'christ-embassy-tomaro-island@visiondouble.app', 'CE041@Vd2025!'],
                ['Christ Embassy Agala 1', 'christ-embassy-agala-1@visiondouble.app', 'CE042@Vd2025!'],
                ['Christ Embassy Agala 2', 'christ-embassy-agala-2@visiondouble.app', 'CE043@Vd2025!'],
                ['Christ Embassy Manager', 'christ-embassy-manager@visiondouble.app', 'CE044@Vd2025!'],
                ['Chris Embassy Tarkwa Bay Church', 'chris-embassy-tarkwa-bay-church@visiondouble.app', 'CE045@Vd2025!'],
                ['Christ Embassy Igbologun Island Church', 'christ-embassy-igbologun-island-church@visiondouble.app', 'CE046@Vd2025!'],
                ['Christ Embassy Itunagan Island', 'christ-embassy-itunagan-island@visiondouble.app', 'CE047@Vd2025!'],
                ['Christ Embassy Bishopkoji Church', 'christ-embassy-bishopkoji-church@visiondouble.app', 'CE048@Vd2025!'],
                ['Christ Embassy Whlakoji Church', 'christ-embassy-whlakoji-church@visiondouble.app', 'CE049@Vd2025!'],
            ],
            'Ajah Group' => [
                ['Christ Embassy Ajah Church', 'christ-embassy-ajah-church@visiondouble.app', 'CE050@Vd2025!'],
                ['Christ Embassy Addo Road Church', 'christ-embassy-addo-road-church@visiondouble.app', 'CE051@Vd2025!'],
                ['Christ Embassy Berger Road', 'christ-embassy-berger-road@visiondouble.app', 'CE052@Vd2025!'],
                ['Christ Embassy Addo Road 2, Badore', 'christ-embassy-addo-road-2-badore@visiondouble.app', 'CE053@Vd2025!'],
                ['Christ Embassy Ajah Yoruba Language Church Egun', 'christ-embassy-ajah-yoruba-language-church-egun@visiondouble.app', 'CE054@Vd2025!'],
                ['Christ Embassy Ajah Yoruba Language Church Oke-Ira', 'christ-embassy-ajah-yoruba-language-church-oke-ira@visiondouble.app', 'CE055@Vd2025!'],
                ['Christ Embassy Okeiranla', 'christ-embassy-okeiranla@visiondouble.app', 'CE056@Vd2025!'],
                ['Christ Embassy Ajah Sunrise Church', 'christ-embassy-ajah-sunrise-church@visiondouble.app', 'CE057@Vd2025!'],
            ],
            'Owode-Badore Group' => [
                ['Christ Embassy Owode Church 1', 'christ-embassy-owode-church-1@visiondouble.app', 'CE058@Vd2025!'],
                ['Christ Embassy Owode Church 2', 'christ-embassy-owode-church-2@visiondouble.app', 'CE059@Vd2025!'],
                ['Christ Embassy Badore', 'christ-embassy-badore@visiondouble.app', 'CE060@Vd2025!'],
                ['Christ Embassy Badore Waterside Church', 'christ-embassy-badore-waterside-church@visiondouble.app', 'CE061@Vd2025!'],
                ['Christ Embassy Langbasa', 'christ-embassy-langbasa@visiondouble.app', 'CE062@Vd2025!'],
                ['Christ Embassy Seaside', 'christ-embassy-seaside@visiondouble.app', 'CE063@Vd2025!'],
            ],
            'Ajiwe Group' => [
                ['Christ Embassy Ajiwe Mid-Morning Service', 'christ-embassy-ajiwe-mid-morning-service@visiondouble.app', 'CE064@Vd2025!'],
                ['Christ Embassy Ajiwe Sunrise Church', 'christ-embassy-ajiwe-sunrise-church@visiondouble.app', 'CE065@Vd2025!'],
                ['Christ Embassy Ajiwe Evening Church', 'christ-embassy-ajiwe-evening-church@visiondouble.app', 'CE066@Vd2025!'],
                ['Christ Embassy Ajiwe Ilanla Church', 'christ-embassy-ajiwe-ilanla-church@visiondouble.app', 'CE067@Vd2025!'],
                ['Christ Embassy Ilaje', 'christ-embassy-ilaje@visiondouble.app', 'CE068@Vd2025!'],
                ['Christ Embassy Ilaje Yoruba Language Church', 'christ-embassy-ilaje-yoruba-language-church@visiondouble.app', 'CE069@Vd2025!'],
                ['Christ Embassy Alaguntan', 'christ-embassy-alaguntan@visiondouble.app', 'CE070@Vd2025!'],
                ['Christ Embassy Thomas Estate', 'christ-embassy-thomas-estate@visiondouble.app', 'CE071@Vd2025!'],
                ['Christ Embassy Owonikoko', 'christ-embassy-owonikoko@visiondouble.app', 'CE072@Vd2025!'],
                ['Christ Embassy Atlantic Estate', 'christ-embassy-atlantic-estate@visiondouble.app', 'CE073@Vd2025!'],
            ],
            'Mobil Road Group' => [
                ['Christ Embassy Mobil Road', 'christ-embassy-mobil-road@visiondouble.app', 'CE074@Vd2025!'],
                ['Christ Embassy Latest Base Church', 'christ-embassy-latest-base-church@visiondouble.app', 'CE075@Vd2025!'],
                ['Christ Embassy Okun Ajah', 'christ-embassy-okun-ajah@visiondouble.app', 'CE076@Vd2025!'],
                ['Christ Embassy Okun Mopol', 'christ-embassy-okun-mopol@visiondouble.app', 'CE077@Vd2025!'],
                ['Christ Embassy Okun-Mopo 2', 'christ-embassy-okun-mopo-2@visiondouble.app', 'CE078@Vd2025!'],
                ['Christ Embassy Okun-Mopo Community Church', 'christ-embassy-okun-mopo-community-church@visiondouble.app', 'CE079@Vd2025!'],
                ['Christ Embassy Moba', 'christ-embassy-moba@visiondouble.app', 'CE080@Vd2025!'],
                ['Christ Embassy Megamound', 'christ-embassy-megamound@visiondouble.app', 'CE081@Vd2025!'],
            ],
            'Ogombo Group' => [
                ['Christ Embassy Ogombo 1', 'christ-embassy-ogombo-1@visiondouble.app', 'CE082@Vd2025!'],
                ['Christ Embassy Ogombo Central Church', 'christ-embassy-ogombo-central-church@visiondouble.app', 'CE083@Vd2025!'],
                ['Christ Embassy Ogombo 2', 'christ-embassy-ogombo-2@visiondouble.app', 'CE084@Vd2025!'],
                ['Christ Embassy Terra Annex', 'christ-embassy-terra-annex@visiondouble.app', 'CE085@Vd2025!'],
                ['Christ Embassy Newtown', 'christ-embassy-newtown@visiondouble.app', 'CE086@Vd2025!'],
                ['Christ Embassy Newton 2', 'christ-embassy-newton-2@visiondouble.app', 'CE087@Vd2025!'],
                ['Christ Embassy Yoruba Language Church, Ogombo', 'christ-embassy-yoruba-language-church-ogombo@visiondouble.app', 'CE088@Vd2025!'],
            ],
            'Alasia Group' => [
                ['Christ Embassy Alasia', 'christ-embassy-alasia@visiondouble.app', 'CE089@Vd2025!'],
                ['Christ Embassy Ologufe, Ibeju Lekki', 'christ-embassy-ologufe-ibeju-lekki@visiondouble.app', 'CE090@Vd2025!'],
                ['Christ Embassy Bolonpelu', 'christ-embassy-bolonpelu@visiondouble.app', 'CE091@Vd2025!'],
                ['Christ Embassy Gbetu', 'christ-embassy-gbetu@visiondouble.app', 'CE092@Vd2025!'],
                ['Christ Embassy Iwereku', 'christ-embassy-iwereku@visiondouble.app', 'CE093@Vd2025!'],
                ['Christ Embassy Ogidan', 'christ-embassy-ogidan@visiondouble.app', 'CE094@Vd2025!'],
                ['Christ Embassy Charis Center', 'christ-embassy-charis-center@visiondouble.app', 'CE095@Vd2025!'],
                ['Christ Embassy New Abijo Church', 'christ-embassy-new-abijo-church@visiondouble.app', 'CE096@Vd2025!'],
                ['Christ Embassy Eko-Akete', 'christ-embassy-eko-akete@visiondouble.app', 'CE097@Vd2025!'],
                ['Christ Embassy Elesekan', 'christ-embassy-elesekan@visiondouble.app', 'CE098@Vd2025!'],
                ['Christ Embassy Monastery Road Church', 'christ-embassy-monastery-road-church@visiondouble.app', 'CE099@Vd2025!'],
                ['Christ Embassy Lewu Community', 'christ-embassy-lewu-community@visiondouble.app', 'CE100@Vd2025!'],
                ['Christ Embassy Ogunfayo', 'christ-embassy-ogunfayo@visiondouble.app', 'CE101@Vd2025!'],
            ],
            'Abijo-Sub Group' => [
                ['Christ Embassy Abijo', 'christ-embassy-abijo@visiondouble.app', 'CE102@Vd2025!'],
                ['Christ Embassy Majek', 'christ-embassy-majek@visiondouble.app', 'CE103@Vd2025!'],
            ],
            'Tedo Group' => [
                ['Christ Embassy Tedo', 'christ-embassy-tedo@visiondouble.app', 'CE104@Vd2025!'],
                ['Christ Embassy Fidiso', 'christ-embassy-fidiso@visiondouble.app', 'CE105@Vd2025!'],
                ['Christ Embassy Miracle Avenue, Ogombo Road', 'christ-embassy-miracle-avenue-ogombo-road@visiondouble.app', 'CE106@Vd2025!'],
                ['Christ Embassy Corner Bus Stop', 'christ-embassy-corner-bus-stop@visiondouble.app', 'CE107@Vd2025!'],
                ['Christ Embassy Atlantic Estate Tedo', 'christ-embassy-atlantic-estate-tedo@visiondouble.app', 'CE108@Vd2025!'],
                ['Christ Embassy Silverland', 'christ-embassy-silverland@visiondouble.app', 'CE109@Vd2025!'],
                ['Christ Embassy Afribank Road-Tedo', 'christ-embassy-afribank@visiondouble.app', 'CE109@Vd2025!'],
            ],
            'Kajola Group' => [
                ['Christ Embassy Kajola Lakowe', 'christ-embassy-kajola-lakowe@visiondouble.app', 'CE110@Vd2025!'],
                ['Christ Embassy Peru', 'christ-embassy-peru@visiondouble.app', 'CE111@Vd2025!'],
                ['Christ Embassy Onosa', 'christ-embassy-onosa@visiondouble.app', 'CE112@Vd2025!'],
                ['Christ Embassy Ibeju-Agbe', 'christ-embassy-ibeju-agbe@visiondouble.app', 'CE113@Vd2025!'],
                ['Christ Embassy Igbojia', 'christ-embassy-igbojia@visiondouble.app', 'CE114@Vd2025!'],
                ['Christ Embassy Dessa', 'christ-embassy-dessa@visiondouble.app', 'CE115@Vd2025!'],
                ['Christ Embassy Dessa Church', 'christ-embassy-dessa-church@visiondouble.app', 'CE116@Vd2025!'],
                ['Christ Embassy Shapati Garrison Arena', 'christ-embassy-shapati-garrison-arena@visiondouble.app', 'CE117@Vd2025!'],
                ['Christ Embassy Aiyeteju', 'christ-embassy-aiyeteju@visiondouble.app', 'CE118@Vd2025!'],
                ['Christ Embassy Baba Adisa', 'christ-embassy-baba-adisa-2@visiondouble.app', 'CE119@Vd2025!'],
                ['Christ Embassy Igando', 'christ-embassy-igando@visiondouble.app', 'CE120@Vd2025!'],
                ['Christ Embassy Alaogba', 'christ-embassy-alaogba@visiondouble.app', 'CE121@Vd2025!'],
                ['Christ Embassy Arapagi', 'christ-embassy-arapagi@visiondouble.app', 'CE122@Vd2025!'],
            ],
            'Onishon Group' => [
                ['Christ Embassy Onishon', 'christ-embassy-onishon@visiondouble.app', 'CE123@Vd2025!'],
                ['Christ Embassy Bogije', 'christ-embassy-bogije@visiondouble.app', 'CE124@Vd2025!'],
                ['Christ Embassy Oribanwa', 'christ-embassy-oribanwa@visiondouble.app', 'CE125@Vd2025!'],
                ['Christ Embassy Adeba', 'christ-embassy-adeba@visiondouble.app', 'CE126@Vd2025!'],
                ['Christ Embassy Ogunfayo', 'christ-embassy-ogunfayo-2@visiondouble.app', 'CE127@Vd2025!'],
                ['Oribanwa Phase 2 Sc', 'oribanwa-phase-2-sc@visiondouble.app', 'CE128@Vd2025!'],
            ],
            'Eputu Group' => [
                ['Christ Embassy Oasis Of Grace', 'christ-embassy-oasis-of-grace@visiondouble.app', 'CE129@Vd2025!'],
                ['Christ Embassy Awoyaya', 'christ-embassy-awoyaya@visiondouble.app', 'CE130@Vd2025!'],
                ['Christ Embassy Eputu 2', 'christ-embassy-eputu-2@visiondouble.app', 'CE131@Vd2025!'],
                ['Christ Embassy Labora', 'christ-embassy-labora@visiondouble.app', 'CE132@Vd2025!'],
                ['Christ Embassy Parapo', 'christ-embassy-parapo@visiondouble.app', 'CE133@Vd2025!'],
                ['Christ Embassy Global', 'christ-embassy-global@visiondouble.app', 'CE134@Vd2025!'],
                ['Christ Embassy Garrison', 'christ-embassy-garrison@visiondouble.app', 'CE135@Vd2025!'],
                ['Christ Embassy Genesis', 'christ-embassy-genesis@visiondouble.app', 'CE136@Vd2025!'],
                ['Christ Embassy Imedu', 'christ-embassy-imedu@visiondouble.app', 'CE137@Vd2025!'],
                ['Christ Embassy Olowopopo', 'christ-embassy-olowopopo@visiondouble.app', 'CE138@Vd2025!'],
            ],
            'Epe Group' => [
                ['Christ Embassy Epe Central', 'christ-embassy-epe-central@visiondouble.app', 'CE139@Vd2025!'],
                ['Christ Embassy Iraye Epe', 'christ-embassy-iraye-epe@visiondouble.app', 'CE140@Vd2025!'],
                ['Christ Embassy Hospital Road, Epe', 'christ-embassy-hospital-road-epe@visiondouble.app', 'CE141@Vd2025!'],
                ['Christ Embassy Marina Epe', 'christ-embassy-marina-epe@visiondouble.app', 'CE142@Vd2025!'],
                ['Christ Embassy Temu Epe', 'christ-embassy-temu-epe@visiondouble.app', 'CE143@Vd2025!'],
                ['Christ Embassy Eredo Epe', 'christ-embassy-eredo-epe@visiondouble.app', 'CE144@Vd2025!'],
                ['Christ Embassy Omu Epe', 'christ-embassy-omu-epe@visiondouble.app', 'CE145@Vd2025!'],
                ['Christ Embassy Mojoda', 'christ-embassy-mojoda@visiondouble.app', 'CE146@Vd2025!'],
                ['Christ Embassy Okegun', 'christ-embassy-okegun@visiondouble.app', 'CE147@Vd2025!'],
                ['Christ Embassy Igodu Epe', 'christ-embassy-igodu-epe@visiondouble.app', 'CE148@Vd2025!'],
                ['Christ Embassy Odomola', 'christ-embassy-odomola@visiondouble.app', 'CE149@Vd2025!'],
                ['Christ Embassy Papa', 'christ-embassy-papa@visiondouble.app', 'CE150@Vd2025!'],
                ['Christ Embassy Shala', 'christ-embassy-shala@visiondouble.app', 'CE151@Vd2025!'],
            ],
            'Youth Church Group' => [
                ['Christ Embassy Lekki Youth Church', 'christ-embassy-lekki-youth-church@visiondouble.app', 'CE152@Vd2025!'],
                ['Christ Embassy VI Youth Church', 'christ-embassy-vi-youth-church@visiondouble.app', 'CE153@Vd2025!'],
                ['Christ Embassy Ajah Youth Church', 'christ-embassy-ajah-youth-church@visiondouble.app', 'CE154@Vd2025!'],
                ['Christ Embassy Ogombo Youth Church', 'christ-embassy-ogombo-youth-church@visiondouble.app', 'CE155@Vd2025!'],
                ['Christ Embassy Charis Center Youth Church', 'christ-embassy-charis-center-youth-church@visiondouble.app', 'CE156@Vd2025!'],
                ['Christ Embassy Gbetu Youth Church', 'christ-embassy-gbetu-youth-church@visiondouble.app', 'CE157@Vd2025!'],
                ['Christ Embassy Lakowe Youth Church', 'christ-embassy-lakowe-youth-church@visiondouble.app', 'CE158@Vd2025!'],
                ['Christ Embassy Badore Youth Church', 'christ-embassy-badore-youth-church@visiondouble.app', 'CE159@Vd2025!'],
                ['Christ Embassy Onosa Youth Church', 'christ-embassy-onosa-youth-church@visiondouble.app', 'CE160@Vd2025!'],
                ['Christ Embassy Awoyaya Youth Church', 'christ-embassy-awoyaya-youth-church@visiondouble.app', 'CE161@Vd2025!'],
                ['Christ Embassy Ikoyi 2 Youth Church', 'christ-embassy-ikoyi-2-youth-church@visiondouble.app', 'CE162@Vd2025!'],
                ['Christ Embassy Keffi Youth Church', 'christ-embassy-keffi-youth-church@visiondouble.app', 'CE163@Vd2025!'],
                ['Christ Embassy Bogije Youth Church', 'christ-embassy-bogije-youth-church@visiondouble.app', 'CE164@Vd2025!'],
                ['Christ Embassy Gracious Light Youth Church', 'christ-embassy-gracious-light-youth-church@visiondouble.app', 'CE165@Vd2025!'],
                ['Christ Embassy Chevron Youth Church', 'christ-embassy-chevron-youth-church@visiondouble.app', 'CE166@Vd2025!'],
                ['Christ Embassy Mobil Road Youth Church', 'christ-embassy-mobil-road-youth-church@visiondouble.app', 'CE167@Vd2025!'],
                ['Christ Embassy Eputu Youth Church', 'christ-embassy-eputu-youth-church@visiondouble.app', 'CE168@Vd2025!'],
                ['Christ Embassy Baba Adisa Youth Church', 'christ-embassy-baba-adisa-youth-church@visiondouble.app', 'CE169@Vd2025!'],
                ['Christ Embassy Thomas Estate Youth Church', 'christ-embassy-thomas-estate-youth-church@visiondouble.app', 'CE170@Vd2025!'],
            ],
        ];

        foreach ($data as $groupName => $churches) {
            $group = Group::firstOrCreate(['name' => $groupName]);

            foreach ($churches as [$churchName, $email, $password]) {
                $church = Church::firstOrCreate(
                    ['name' => $churchName, 'group_id' => $group->id],
                    ['first_timers_count' => 0, 'retained_count' => 0, 'current_week' => 1, 'completion_rate' => 0]
                );

                User::firstOrCreate(
                    ['email' => $email],
                    [
                        'name' => $churchName.' Admin',
                        'password' => Hash::make($password),
                        'role' => 'church',
                        'church_id' => $church->id,
                    ]
                );
            }
        }
    }
}
