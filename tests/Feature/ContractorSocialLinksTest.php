<?php

namespace Tests\Feature;

use App\Models\Contractor;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class ContractorSocialLinksTest extends TestCase
{
    use DatabaseTransactions;

    public function test_only_filled_social_links_are_displayed(): void
    {
        $company = Contractor::create([
            'short_name' => 'Проверка социальных сетей',
            'status' => 'approved',
            'social_telegram' => null,
            'social_vk' => ' ',
            'social_whatsapp' => '#',
        ]);

        $this->get(route('organizations.show', $company->slug))->assertOk()
            ->assertDontSee('Социальные сети')
            ->assertDontSee('agent-social-icon', false);

        $company->update(['social_vk' => 'https://vk.ru/example', 'social_max' => 'https://max.ru/example']);

        $response = $this->get(route('organizations.show', $company->slug))->assertOk()
            ->assertSee('Социальные сети')
            ->assertSee('href="https://vk.ru/example"', false)
            ->assertSee('href="https://max.ru/example"', false);
        $this->assertSame(2, substr_count($response->getContent(), 'agent-social-icon'));
    }
}
