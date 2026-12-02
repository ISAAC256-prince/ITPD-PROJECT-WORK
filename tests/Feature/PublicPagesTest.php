<?php

namespace Tests\Feature;

use Tests\TestCase;

class PublicPagesTest extends TestCase
{
    public function test_home_page_displays_resident_registration_before_sign_in(): void
    {
        $response = $this->get('/')
            ->assertOk()
            ->assertSee('Create your resident account')
            ->assertSee('Create resident account')
            ->assertSee('Sign in')
            ->assertSee('action="'.route('register').'"', false)
            ->assertSee('action="'.route('login.store').'"', false);

        $this->assertLessThan(
            strpos($response->getContent(), 'action="'.route('login.store').'"'),
            strpos($response->getContent(), 'action="'.route('register').'"')
        );
    }

    public function test_about_and_contact_pages_are_public_and_include_site_navigation(): void
    {
        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Cleaner streets start with better information.')
            ->assertSee(route('contact'), false)
            ->assertSee('All rights reserved.');

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('We’re here to help keep the city moving.')
            ->assertSee('kcca@org.ac.ug')
            ->assertSee('with your location and any relevant details')
            ->assertSee('mailto:kcca@org.ac.ug', false)
            ->assertSee(route('about'), false)
            ->assertSee('All rights reserved.');
    }
}
