<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AiPromptTemplateRestoreSeeder extends Seeder
{
    public function run()
    {
        // Bersihkan seluruh template saat ini
        DB::table('aiPromptTemplates')->delete();

        // Template asli bawaan sistem dari PermissionSeederV40.php
        $aiTemplates = [
            ['id' => '0e832c07-8a82-4a5b-b415-cc4b466a9056', 'name' => 'Generate tags and keywords for youtube video', 'description' => 'Generate tags and keywords for youtube video', 'promptInput' => 'Generate tags and keywords about **title** for youtube video.', 'modifiedDate' => '2025-04-24 08:06:48'],
            ['id' => '18849032-284e-4ea5-adaf-35ee52e4ddc4', 'name' => 'Generate testimonial', 'description' => 'Generate testimonial', 'promptInput' => 'Generate testimonial for **subject**. Include details about how it helped you and what you like best about it.', 'modifiedDate' => '2025-04-24 07:57:12'],
            ['id' => '1a4e4a31-f197-4e6f-a58a-e599f216f6ce', 'name' => 'Generate blog post conclusion', 'description' => 'Generate blog post conclusion', 'promptInput' => 'Write blog post conclusion about title: **title**. And the description is **description**.', 'modifiedDate' => '2025-04-24 08:03:29'],
            ['id' => '20804416-cb1b-4016-840d-6f6d625ac210', 'name' => 'Write Problem Agitate Solution', 'description' => 'Write Problem Agitate Solution', 'promptInput' => 'Write Problem-Agitate-Solution copy for the **description**.', 'modifiedDate' => '2025-04-24 07:57:56'],
            ['id' => '30d72e36-1ef7-4ba9-8a8d-db119c013157', 'name' => 'Generate Google ads headline for product.', 'description' => 'Generate Google ads headline for product.', 'promptInput' => 'Write Google ads headline product name: **product name**. Description is **description**. Audience is **audience**.', 'modifiedDate' => '2025-04-24 08:47:44'],
            ['id' => '3b28ed3a-88e3-4d04-8537-039202c28977', 'name' => 'Write me blog section', 'description' => 'Write me blog section', 'promptInput' =>  'Write me blog section about **description**.', 'modifiedDate' => '2025-04-24 07:58:20'],
            ['id' => '3bbe9346-2d34-4f43-8510-ab0f2b290459', 'name' => 'Generate Instagram post caption', 'description' => 'Generate Instagram post caption', 'promptInput' =>  'Write Instagram post caption about **title**.', 'modifiedDate' => '2025-04-24 08:07:26'],
            ['id' => '3bc3216e-f5c2-4e93-ae40-50100b166f65', 'name' => 'Post Generator', 'description' => 'Generator Post using Open AI.', 'promptInput' => 'Write a post about **description**.', 'modifiedDate' => '2025-04-23 13:51:27'],
            ['id' => '6e80ce92-ebad-4fbe-a466-d26273695fc7', 'name' => 'Article Generator', 'description' => 'Instantly create unique articles on any topic. Boost engagement, improve SEO, and save time.', 'promptInput' => 'Generate article about **article title**', 'modifiedDate' => '2025-04-23 13:36:00'],
            ['id' => '783724b2-f4ed-473b-af76-6952724aa880', 'name' => 'Generate instagram hastags.', 'description' => 'Generate instagram hastags.', 'promptInput' => 'Write instagram hastags for **keywords**.',  'modifiedDate' => '2025-04-24 08:07:57'],
            ['id' => '8650d81b-2cf3-4fa3-9123-7426bbbd4d94', 'name' => 'Write product description for Product name', 'description' => 'Write product description for Product name', 'promptInput' => 'Write product description for **product name**.', 'modifiedDate' => '2025-04-24 07:55:55'],
            ['id' => '8985b3bb-c69d-4d3b-a8bc-6baecef2c358', 'name' => 'Generate google ads description for product.', 'description' => 'Generate google ads description for product.', 'promptInput' => 'Write google ads description product name: **product name**. Description is **description**. Audience is **audience**.', 'modifiedDate' => '2025-04-24 08:49:24'],
            ['id' => '8a361cde-138b-4fcd-950b-8e759983a3ac', 'name' => 'Grammar Correction', 'description' => 'Grammar Correction', 'promptInput' => 'Correct the grammar. Text is **description**.', 'modifiedDate' => '2025-04-24 08:55:42'],
            ['id' => '8c288cf3-1ff0-4d40-a98c-2744b954e54f', 'name' => 'Generate pros & cons', 'description' => 'Generate pros & cons', 'promptInput' => 'Generate pros & cons about title:  **title**. Description is **description**.', 'modifiedDate' => '2025-04-24 08:50:36'],
            ['id' => '8c94a143-a07e-4c9d-947c-6a1168c68647', 'name' => 'Email Generator', 'description' =>  'Email Generator', 'promptInput' => 'Write email about title: **subject**, description: **description**.', 'modifiedDate' => '2025-04-24 08:51:56'],
            ['id' => '913a8628-b4f2-41e2-a1aa-f44331afcf00', 'name' => 'Newsletter Generator',  'description' => 'Newsletter Generator', 'promptInput' => 'generate newsletter template about product title: **title**, reason: **subject** description: **description**.', 'modifiedDate' => '2025-04-24 08:53:00'],
            ['id' => '98511559-7b1a-42f6-b924-2430a1bdfd5a', 'name' => 'Generate Facebook ads title', 'description' =>  'Generate Facebook ads title', 'promptInput' => 'Write Facebook ads title about title: **title**. And description is **description**.', 'modifiedDate' => '2025-04-24 08:46:58'],
            ['id' => 'a72ce7d0-720f-48ac-b7f7-7ab25d73a72c', 'name' => 'Summarize Text', 'description' => 'Summarize Text', 'promptInput' => 'Summarize the following text: **text**.', 'modifiedDate' => '2025-04-23 13:57:10'],
            ['id' => 'b9e114c7-a2f1-4777-b43a-e36b1e146dbc', 'name' => 'FAQ Generator', 'description' => 'FAQ Generator', 'promptInput' => 'Answer like faq about subject: **title** Description is **description**.', 'modifiedDate' => '2025-04-24 08:51:34'],
            ['id' => 'c1804540-d86a-48c6-a321-05f13630f262', 'name' => 'Generate website meta description', 'description' => 'Generate website meta description', 'promptInput' =>  'Generate website meta description site name: **title** Description is **description**.', 'modifiedDate' => '2025-04-24 08:51:04'],
            ['id' => 'ca26c30b-e537-4c9f-a4b9-ec4cc7b95a1b', 'name' => 'Rewrite content', 'description' => 'Rewrite content', 'promptInput' =>  'Rewrite content:  **contents**.', 'modifiedDate' => '2025-04-24 08:49:45'],
            ['id' => 'd35d6c5d-9146-464e-bfa9-196f9db0b251', 'name' => 'Generate one paragraph', 'description' => 'Generate one paragraph', 'promptInput' =>  'Generate one paragraph about:  **description**. Keywords are **keywords**.', 'modifiedDate' => '2025-04-24 08:50:11'],
            ['id' => 'd8d81df2-2859-4c6d-99aa-eb6dabb9cc01', 'name' => 'Post Title Generator', 'description' => 'Generator a Post Title from Post Description.', 'promptInput' =>  'Generate Post title about **description**', 'modifiedDate' => '2025-04-23 13:55:24'],
            ['id' => 'ddf9b4d8-1ffc-4582-92f7-6e4adc667c95', 'name' => 'Generate  company social media post', 'description' => 'Generate  company social media post', 'promptInput' =>  'Write in company social media post, company name: **company name**. About: **description**.', 'modifiedDate' => '2025-04-24 08:44:33'],
            ['id' => 'e884ec96-547c-4f81-99e9-40eed842f8b5', 'name' => 'Generate youtube video description', 'description' => 'Generate youtube video description', 'promptInput' =>  'write youtube video description about **title**.', 'modifiedDate' => '2025-04-24 08:05:13'],
            ['id' => 'ea82c689-ad2a-4b54-b11b-4545af7a236d', 'name' => 'Generate YouTube video titles', 'description' => 'Generate YouTube video titles', 'promptInput' =>  'Craft captivating, attention-grabbing video titles about **description** for YouTube rankings.', 'modifiedDate' => '2025-04-24 08:06:08'],
            ['id' => 'f3431223-1eba-4f47-b1f5-8a990a3022af', 'name' => 'Email Answer Generator', 'description' => 'Email Answer Generator', 'promptInput' => 'answer this email content: **description**.', 'modifiedDate' => '2025-04-24 08:52:18'],
            ['id' => 'f7057b73-0db5-4fe6-bc5e-44cb9e1b35e4', 'name' => 'Generate blog post introduction', 'description' => 'Generate blog post introduction', 'promptInput' => 'Write blog post intro about title: **title**. And the description is **description**.', 'modifiedDate' => '2025-04-24 08:02:27'],
            ['id' => 'fd71e2b4-427f-40d9-8ab3-b616fc0cf09b', 'name' => 'Generate Facebook ads text', 'description' => 'Generate Facebook ads text', 'promptInput' => 'Write facebook ads text about title: **title**. And the description is **description**.',  'modifiedDate' => '2025-04-24 08:04:16'],
            ['id' => 'fe9b5264-64a2-4772-a033-00088cf11d07', 'name' => 'Generate blog post idea', 'description' => 'Generate blog post idea', 'promptInput' => 'Write blog post article ideas about **description**.', 'modifiedDate' => '2025-04-24 08:01:51']
        ];

        DB::table('aiPromptTemplates')->insert($aiTemplates);
    }
}
