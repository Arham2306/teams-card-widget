<?php
if (! defined('ABSPATH')) exit;

class Team_Cards_Widget extends \Elementor\Widget_Base {

  public function get_name() {
    return 'team_cards';
  }

  public function get_title() {
    return __('Team Cards', 'plugin-name');
  }

  public function get_icon() {
    return 'eicon-person';
  }

  public function get_categories() {
    return ['basic'];
  }

  protected function register_controls() {
    // === Content Tab ===
    $this->start_controls_section(
      'content_section',
      ['label' => __('Team Members', 'plugin-name')]
    );

    $social_repeater = new \Elementor\Repeater();
    $social_repeater->add_control(
      'icon',
      [
        'label' => __('Icon', 'plugin-name'),
        'type' => \Elementor\Controls_Manager::ICONS,
        'default' => [
          'value' => 'fab fa-linkedin',
          'library' => 'fa-brands',
        ],
      ]
    );
    $social_repeater->add_control(
      'url',
      [
        'label' => __('URL', 'plugin-name'),
        'type' => \Elementor\Controls_Manager::URL,
        'placeholder' => __('https://example.com', 'plugin-name'),
      ]
    );

    $repeater = new \Elementor\Repeater();
    $repeater->add_control('member_name', [
      'label' => __('Name', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::TEXT
    ]);
    $repeater->add_control('member_title', [
      'label' => __('Title', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::TEXT
    ]);
    $repeater->add_control('member_image', [
      'label' => __('Image', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::MEDIA
    ]);
    $repeater->add_control('member_bio', [
      'label' => __('Bio', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::WYSIWYG
    ]);
    $repeater->add_control('member_socials', [
      'label' => __('Social Icons', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::REPEATER,
      'fields' => $social_repeater->get_controls(),
      'title_field' => '<i class="{{{ icon.value }}}"></i> {{{ url.url }}}',
    ]);

    $this->add_control('team_list', [
      'label' => __('Team Members', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::REPEATER,
      'fields' => $repeater->get_controls(),
      'title_field' => '{{{ member_name }}}',
    ]);

    $this->end_controls_section();

    // === Style Tab ===
    $this->start_controls_section(
      'style_section',
      ['label' => __('Cards', 'plugin-name'), 'tab' => \Elementor\Controls_Manager::TAB_STYLE]
    );

    $this->add_control('card_bg', [
      'label' => __('Card Background', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .card' => 'background-color: {{VALUE}};'],
    ]);

    $this->add_control('card_bg_hover', [
      'label' => __('Card Hover Background', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .card:hover' => 'background-color: {{VALUE}};'],
    ]);

    $this->add_control('title_color', [
      'label' => __('Title Color', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .card-title' => 'color: {{VALUE}};'],
    ]);

    $this->add_group_control(
      \Elementor\Group_Control_Typography::get_type(),
      [
        'name' => 'title_typography',
        'label' => __('Title Typography', 'plugin-name'),
        'selector' => '{{WRAPPER}} .card-title',
      ]
    );

    $this->add_control('title_bg_color', [
      'label' => __('Title Background', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .card-title' => 'background-color: {{VALUE}};'],
    ]);

    $this->add_responsive_control('title_padding', [
      'label' => __('Title Padding', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::DIMENSIONS,
      'selectors' => [
        '{{WRAPPER}} .card-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
      ],
    ]);

    $this->add_responsive_control('title_border_radius', [
      'label' => __('Title Border Radius', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::DIMENSIONS,
      'selectors' => [
        '{{WRAPPER}} .card-title' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
      ],
    ]);

    $this->add_control('name_color', [
      'label' => __('Name Color', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::COLOR,
      'selectors' => ['{{WRAPPER}} .card h3' => 'color: {{VALUE}};'],
    ]);

    $this->add_group_control(
      \Elementor\Group_Control_Typography::get_type(),
      [
        'name' => 'name_typography',
        'label' => __('Name Typography', 'plugin-name'),
        'selector' => '{{WRAPPER}} .card h3',
      ]
    );

    $this->add_responsive_control('cards_gap', [
      'label' => __('Cards Gap', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::SLIDER,
      'selectors' => ['{{WRAPPER}} .card-grid-leadership' => 'gap: {{SIZE}}{{UNIT}};'],
    ]);

    $this->add_responsive_control('cards_columns', [
      'label' => __('Columns', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::NUMBER,
      'min' => 1,
      'max' => 6,
      'default' => 3,
      'selectors' => [
        '{{WRAPPER}} .card-grid-leadership' => 'grid-template-columns: repeat({{VALUE}}, 1fr);',
      ],
    ]);

    $this->add_responsive_control('card_border_radius', [
      'label' => __('Border Radius', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::DIMENSIONS,
      'selectors' => [
        '{{WRAPPER}} .card' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
      ],
    ]);

    $this->add_group_control(
      \Elementor\Group_Control_Box_Shadow::get_type(),
      [
        'name' => 'card_box_shadow',
        'label' => __('Box Shadow', 'plugin-name'),
        'selector' => '{{WRAPPER}} .card',
      ]
    );

    $this->add_responsive_control('card_padding', [
      'label' => __('Card Padding', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::DIMENSIONS,
      'selectors' => [
        '{{WRAPPER}} .card' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
      ],
    ]);

    $this->add_responsive_control('card_image_size', [
      'label' => __('Image Width', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::SLIDER,
      'selectors' => [
        '{{WRAPPER}} .card img' => 'width: {{SIZE}}{{UNIT}}; height: auto;',
      ],
    ]);

    $this->add_responsive_control('card_text_align', [
      'label' => __('Text Alignment', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::CHOOSE,
      'options' => [
        'left' => ['title' => __('Left', 'plugin-name'), 'icon' => 'eicon-text-align-left'],
        'center' => ['title' => __('Center', 'plugin-name'), 'icon' => 'eicon-text-align-center'],
        'right' => ['title' => __('Right', 'plugin-name'), 'icon' => 'eicon-text-align-right'],
      ],
      'default' => 'left',
      'selectors' => [
        '{{WRAPPER}} .card' => 'text-align: {{VALUE}};',
      ],
    ]);

    $this->end_controls_section();

    // === Image Style Section ===
    $this->start_controls_section('image_style_section', [
      'label' => __('Image', 'plugin-name'),
      'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
    ]);

    $this->add_responsive_control('image_border_radius', [
      'label' => __('Border Radius', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::DIMENSIONS,
      'selectors' => [
        '{{WRAPPER}} .card img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
      ],
    ]);

    $this->add_group_control(
      \Elementor\Group_Control_Box_Shadow::get_type(),
      [
        'name' => 'image_box_shadow',
        'label' => __('Box Shadow', 'plugin-name'),
        'selector' => '{{WRAPPER}} .card img',
      ]
    );

    $this->add_responsive_control('image_margin_bottom', [
      'label' => __('Spacing Below Image', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::SLIDER,
      'selectors' => [
        '{{WRAPPER}} .card img' => 'margin-bottom: {{SIZE}}{{UNIT}};',
      ],
    ]);

    $this->end_controls_section();

    // === Social Icons Style Section ===
    $this->start_controls_section('social_icons_style', [
      'label' => __('Social Icons', 'plugin-name'),
      'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
    ]);

    $this->add_control('icon_color', [
      'label' => __('Icon Color', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::COLOR,
      'selectors' => [
        '{{WRAPPER}} .social-icons i' => 'color: {{VALUE}};',
      ],
    ]);

    $this->add_control('icon_hover_color', [
      'label' => __('Hover Color', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::COLOR,
      'selectors' => [
        '{{WRAPPER}} .social-icons a:hover i' => 'color: {{VALUE}};',
      ],
    ]);

    $this->add_responsive_control('icon_size', [
      'label' => __('Icon Size', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::SLIDER,
      'selectors' => [
        '{{WRAPPER}} .social-icons i' => 'font-size: {{SIZE}}{{UNIT}};',
      ],
    ]);

    $this->add_responsive_control('icon_spacing', [
      'label' => __('Icon Spacing', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::SLIDER,
      'selectors' => [
        '{{WRAPPER}} .social-icons a' => 'margin-right: {{SIZE}}{{UNIT}};',
      ],
    ]);

    $this->add_responsive_control('icon_alignment', [
      'label' => __('Alignment', 'plugin-name'),
      'type' => \Elementor\Controls_Manager::CHOOSE,
      'options' => [
        'left' => ['title' => __('Left', 'plugin-name'), 'icon' => 'eicon-text-align-left'],
        'center' => ['title' => __('Center', 'plugin-name'), 'icon' => 'eicon-text-align-center'],
        'right' => ['title' => __('Right', 'plugin-name'), 'icon' => 'eicon-text-align-right'],
      ],
      'default' => 'center',
      'selectors' => [
        '{{WRAPPER}} .social-icons' => 'text-align: {{VALUE}};',
      ],
    ]);

    $this->end_controls_section();

    // ========================
// Modal Styling Controls
// ========================
$this->start_controls_section(
    'modal_style_section',
    [
        'label' => __( 'Modal', 'custom-elementor-widgets' ),
        'tab'   => \Elementor\Controls_Manager::TAB_STYLE,
    ]
);

// Modal Background
$this->add_control(
    'modal_background',
    [
        'label'     => __( 'Background Color', 'custom-elementor-widgets' ),
        'type'      => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .modal-content' => 'background-color: {{VALUE}};',
        ],
    ]
);

// Modal Border Radius
$this->add_responsive_control(
    'modal_border_radius',
    [
        'label'      => __( 'Border Radius', 'custom-elementor-widgets' ),
        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
        'size_units' => [ 'px', '%' ],
        'selectors'  => [
            '{{WRAPPER}} .modal-content' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
    ]
);

// Modal Padding
$this->add_responsive_control(
    'modal_padding',
    [
        'label'      => __( 'Padding', 'custom-elementor-widgets' ),
        'type'       => \Elementor\Controls_Manager::DIMENSIONS,
        'size_units' => [ 'px', '%', 'em' ],
        'selectors'  => [
            '{{WRAPPER}} .modal-content' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
        ],
    ]
);

// Modal Max Width
$this->add_responsive_control(
    'modal_max_width',
    [
        'label'     => __( 'Max Width', 'custom-elementor-widgets' ),
        'type'      => \Elementor\Controls_Manager::SLIDER,
        'size_units'=> [ 'px', '%' ],
        'range'     => [
            'px' => [ 'min' => 200, 'max' => 1200 ],
            '%'  => [ 'min' => 20, 'max' => 100 ],
        ],
        'selectors' => [
            '{{WRAPPER}} .modal-content' => 'max-width: {{SIZE}}{{UNIT}};',
        ],
    ]
);

// Close Button Color
$this->add_control(
    'modal_close_color',
    [
        'label'     => __( 'Close Button Color', 'custom-elementor-widgets' ),
        'type'      => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .modal-close' => 'color: {{VALUE}};',
        ],
    ]
);

// Close Button Size
$this->add_control(
    'modal_close_size',
    [
        'label'     => __( 'Close Button Size', 'custom-elementor-widgets' ),
        'type'      => \Elementor\Controls_Manager::SLIDER,
        'size_units'=> [ 'px' ],
        'range'     => [
            'px' => [ 'min' => 10, 'max' => 60 ],
        ],
        'selectors' => [
            '{{WRAPPER}} .modal-close' => 'font-size: {{SIZE}}{{UNIT}};',
        ],
    ]
);

// Modal Heading Typography
$this->add_group_control(
    \Elementor\Group_Control_Typography::get_type(),
    [
        'name'     => 'modal_heading_typography',
        'label'    => __( 'Heading Typography', 'custom-elementor-widgets' ),
        'selector' => '{{WRAPPER}} .modal-content h2',
    ]
);

// Modal Body Typography
$this->add_group_control(
    \Elementor\Group_Control_Typography::get_type(),
    [
        'name'     => 'modal_body_typography',
        'label'    => __( 'Body Typography', 'custom-elementor-widgets' ),
        'selector' => '{{WRAPPER}} .modal-content p',
    ]
);

$this->add_control(
    'modal_heading_color',
    [
        'label'     => __( 'Heading Color', 'custom-elementor-widgets' ),
        'type'      => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .modal-content h2' => 'color: {{VALUE}};',
        ],
    ]
);

// Modal Body Text Color
$this->add_control(
    'modal_body_color',
    [
        'label'     => __( 'Body Text Color', 'custom-elementor-widgets' ),
        'type'      => \Elementor\Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .modal-content p' => 'color: {{VALUE}};',
        ],
    ]
);

$this->end_controls_section();

  }

  protected function render() {
    $settings = $this->get_settings_for_display(); ?>
    
    <div class="card-grid-leadership">
      <?php foreach ($settings['team_list'] as $member) : ?>
        <div class="card" onclick="openModal('<?php echo esc_js($member['member_name']); ?>','<?php echo esc_js($member['member_bio']); ?>')">
          <?php if (!empty($member['member_image']['url'])) : ?>
            <img src="<?php echo esc_url($member['member_image']['url']); ?>" alt="<?php echo esc_attr($member['member_name']); ?>">
          <?php endif; ?>

          <h3><?php echo esc_html($member['member_name']); ?></h3>
          <p class="card-title"><?php echo esc_html($member['member_title']); ?></p>

          <?php if (!empty($member['member_socials'])) : ?>
            <div class="social-icons">
              <?php foreach ($member['member_socials'] as $social) : ?>
                <?php if (!empty($social['icon']['value'])) : ?>
                  <a href="<?php echo esc_url($social['url']['url']); ?>" target="_blank">
                    <i class="<?php echo esc_attr($social['icon']['value']); ?>"></i>
                  </a>
                <?php endif; ?>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
        </div>
      <?php endforeach; ?>
    </div>

    <div class="modal" id="profileModal">
      <div class="modal-content">
        <span class="modal-close" onclick="closeModal()">&times;</span>
        <h2 id="modalTitle"></h2>
        <p id="modalDescription"></p>
      </div>
    </div>
  <?php
  }
}
