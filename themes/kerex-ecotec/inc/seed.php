<?php
/**
 * Deterministic Korean demonstration content for local WP-CLI setup.
 *
 * @package Kerex_Ecotec
 */

if ( ! defined( 'WP_CLI' ) || ! WP_CLI ) {
	return;
}

/**
 * Seeds the Ecotec demonstration content.
 */
class Kerex_Seed_Command {
	/** Canonical public URL for the demonstration site. */
	private const SITE_URL = 'https://terex.devfor.link';

	/**
	 * Creates or refreshes the Korean demonstration content.
	 *
	 * ## EXAMPLES
	 *
	 *     wp kerex seed
	 *
	 * @param string[]            $args Positional command arguments.
	 * @param array<string,mixed> $assoc_args Named command arguments.
	 */
	public function __invoke( array $args, array $assoc_args ): void {
		$this->require_administrator();
		update_option( 'home', self::SITE_URL );
		update_option( 'siteurl', self::SITE_URL );

		$families = $this->seed_families();
		$this->seed_products( $families );
		$home_id = $this->seed_home_page();
		$this->seed_menus( $home_id );

		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home_id );
		update_option( 'kerex_demo_seed_version', '1' );

		WP_CLI::success( 'Kerex Korean demonstration content is ready.' );
	}

	/**
	 * Ensures that the command runs with administrator capabilities.
	 */
	private function require_administrator(): void {
		if ( 0 === get_current_user_id() ) {
			$administrators = get_users(
				array(
					'role'    => 'administrator',
					'number'  => 1,
					'orderby' => 'ID',
					'order'   => 'ASC',
					'fields'  => 'ids',
				)
			);

			if ( empty( $administrators ) ) {
				WP_CLI::error( 'Kerex demo content requires an administrator account.' );
			}

			wp_set_current_user( (int) $administrators[0] );
		}

		if ( ! current_user_can( 'manage_options' ) ) {
			WP_CLI::error( 'Only an administrator can seed Kerex demo content.' );
		}
	}

	/**
	 * Creates or updates the six product-family terms.
	 *
	 * @return array<string,int> Term IDs keyed by family slug.
	 */
	private function seed_families(): array {
		$family_names = array(
			'shredding'  => '파쇄기 (Shredders)',
			'screening'  => '선별 장비 (Screening Equipment)',
			'handling'   => '머티리얼 핸들러 (Waste Handlers)',
			'conveying'  => '이송 및 적치 컨베이어 (Conveyors)',
			'separating' => '금속 선별기 (Metal Separator)',
			'composting' => '퇴비 교반기 (Windrow Turners)',
		);
		$family_ids = array();

		foreach ( $family_names as $slug => $name ) {
			$existing = get_term_by( 'slug', $slug, 'ke_product_family' );
			$result   = $existing
				? wp_update_term( $existing->term_id, 'ke_product_family', array( 'name' => $name, 'slug' => $slug ) )
				: wp_insert_term( $name, 'ke_product_family', array( 'slug' => $slug ) );

			if ( is_wp_error( $result ) ) {
				WP_CLI::error( $result->get_error_message() );
			}

			$family_ids[ $slug ] = (int) $result['term_id'];
		}

		return $family_ids;
	}

	/**
	 * Creates or updates representative products and product metadata.
	 *
	 * @param array<string,int> $family_ids Term IDs keyed by family slug.
	 */
	private function seed_products( array $family_ids ): void {
		$this->migrate_product_slug( 'tc-424x', 'tsc-80t' );

		$products = array(
			array(
				'slug'        => 'tbg-630',
				'title'       => 'TBG 630',
				'family'      => 'shredding',
				'description' => '중대형 바이오매스 및 임목·조경 폐기물 처리 현장을 위한 고성능 고속 파쇄기로, 높은 생산성과 편리한 정비성을 제공합니다.',
			),
			array(
				'slug'         => 'phoenix-2100t',
				'title'        => 'Phoenix 2100T',
				'family'       => 'screening',
				'description'  => '까다로운 재활용 현장에서도 높은 처리량과 정밀한 선별을 제공하는 트랙형 트롬멜 스크린입니다.',
				'specs'        => array(
					array( 'label' => '드럼 직경', 'value' => '1.94 m' ),
					array( 'label' => '드럼 길이', 'value' => '6.45 m' ),
					array( 'label' => '장비 중량', 'value' => '31,000 kg (옵션에 따라 상이)' ),
				),
				'features'     => array(
					'대형 투입 호퍼와 고성능 트롬멜이 연속 작업에서 안정적인 처리량을 제공합니다.',
					'독립형 트랙 서브프레임으로 현장 기동성이 뛰어나며, 180° 방사형 미세물 컨베이어를 운전 중 원격 제어할 수 있습니다.',
					'측면 드럼 접근 구조와 스윙아웃 엔진 크래들로 지상에서 일상 점검과 정비를 편리하게 수행할 수 있습니다.',
				),
				'applications' => array(
					'퇴비·바이오매스·토양 선별',
					'임목·조경 폐기물 및 건설·철거(C&D) 폐기물 선별',
					'골재 선별',
				),
				'brochure_url' => 'https://www.terex.com/docs/librariesprovider6/default-document-library/phoenix-2100t_brochure_web_en_r0.pdf?sfvrsn=39528475_1',
			),
			array(
				'slug'        => 'twh-220',
				'title'       => 'TWH 220',
				'family'      => 'handling',
				'description' => '콤팩트한 차체와 뛰어난 기동성·출력을 갖춘 이동식 폐기물 핸들러입니다.',
			),
			array(
				'slug'        => 'tsc-80t',
				'title'       => 'TSC 80T',
				'family'      => 'conveying',
				'description' => '현장 내 휠로더 사용과 자재 재취급을 줄이면서 대용량 스톡파일을 형성하는 Ecotec 트랙 장착형 컨베이어입니다.',
			),
			array(
				'slug'        => 'tms-320',
				'title'       => 'TMS 320',
				'family'      => 'separating',
				'description' => '희토류 드럼 자석과 와전류 선별기를 이용해 혼합 폐기물에서 철·비철 금속을 효율적으로 회수하는 이동식 금속 선별기입니다.',
			),
		);

		foreach ( $products as $menu_order => $product ) {
			$post_id = $this->upsert_post(
				$product['slug'],
				'ke_product',
				array(
					'post_title'   => $product['title'],
					'post_content' => '<p>' . esc_html( $product['description'] ) . '</p>',
					'post_excerpt' => $product['description'],
					'post_status'  => 'publish',
					'menu_order'   => $menu_order,
				)
			);

			$term_result = wp_set_object_terms( $post_id, array( $family_ids[ $product['family'] ] ), 'ke_product_family', false );
			if ( is_wp_error( $term_result ) ) {
				WP_CLI::error( $term_result->get_error_message() );
			}

			update_post_meta( $post_id, '_ke_specs', $product['specs'] ?? array() );
			update_post_meta( $post_id, '_ke_features', $product['features'] ?? array() );
			update_post_meta( $post_id, '_ke_applications', $product['applications'] ?? array() );
			update_post_meta( $post_id, '_ke_brochure_url', $product['brochure_url'] ?? '' );
		}
	}

	/**
	 * Moves a seed-owned legacy product to its corrected canonical slug.
	 *
	 * @param string $legacy_slug Previous product slug.
	 * @param string $canonical_slug Corrected product slug.
	 */
	private function migrate_product_slug( string $legacy_slug, string $canonical_slug ): void {
		$legacy_product    = get_page_by_path( $legacy_slug, OBJECT, 'ke_product' );
		$canonical_product = get_page_by_path( $canonical_slug, OBJECT, 'ke_product' );

		if ( ! $legacy_product instanceof WP_Post ) {
			return;
		}

		if ( $canonical_product instanceof WP_Post ) {
			if ( ! wp_delete_post( $legacy_product->ID, true ) ) {
				WP_CLI::error( 'Could not remove the legacy Ecotec product.' );
			}

			return;
		}

		$result = wp_update_post(
			array(
				'ID'        => $legacy_product->ID,
				'post_name' => $canonical_slug,
			),
			true
		);

		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}
	}

	/**
	 * Creates or updates the static front page.
	 */
	private function seed_home_page(): int {
		$content = <<<'HTML'
<h2>Ecotec에 오신 것을 환영합니다</h2>
<p>Terex Ecotec은 폐기물을 가치 있는 자원으로 바꾸는 파쇄, 선별, 폐기물 핸들링, 이송 및 분리 장비를 제공합니다.</p>
<h2>제품 라인업</h2>
<p>검증된 다섯 가지 장비군으로 다양한 재활용 현장의 생산성을 높이는 솔루션을 만나보세요.</p>
HTML;

		return $this->upsert_post(
			'home',
			'page',
			array(
				'post_title'   => '홈',
				'post_content' => $content,
				'post_excerpt' => '폐기물을 가치 있는 자원으로 전환하는 Terex Ecotec 장비를 소개합니다.',
				'post_status'  => 'publish',
			)
		);
	}

	/**
	 * Upserts one post using its slug as the stable identity.
	 *
	 * @param string              $slug Post slug.
	 * @param string              $post_type Post type.
	 * @param array<string,mixed> $post_data Post fields.
	 */
	private function upsert_post( string $slug, string $post_type, array $post_data ): int {
		$existing = get_page_by_path( $slug, OBJECT, $post_type );
		$data     = array_merge(
			$post_data,
			array(
				'post_name' => $slug,
				'post_type' => $post_type,
			)
		);

		if ( $existing instanceof WP_Post ) {
			$data['ID'] = $existing->ID;
			$result     = wp_update_post( wp_slash( $data ), true );
		} else {
			$result = wp_insert_post( wp_slash( $data ), true );
		}

		if ( is_wp_error( $result ) ) {
			WP_CLI::error( $result->get_error_message() );
		}

		return (int) $result;
	}

	/**
	 * Creates deterministic menu items and assigns both theme locations.
	 *
	 * @param int $home_id Front page ID.
	 */
	private function seed_menus( int $home_id ): void {
		$primary_id = $this->upsert_menu(
			'기본 메뉴',
			array(
				'home'     => array( 'title' => '홈', 'object_id' => $home_id, 'object' => 'page', 'type' => 'post_type' ),
				'products' => array( 'title' => '제품', 'url' => home_url( '/products/' ) ),
				'applications' => array( 'title' => '적용 분야', 'url' => home_url( '/#applications' ) ),
				'about'    => array( 'title' => '회사 소개', 'url' => home_url( '/#about' ) ),
				'support'  => array( 'title' => '문의', 'url' => home_url( '/#support' ) ),
			)
		);
		$footer_id  = $this->upsert_menu(
			'푸터 메뉴',
			array(
				'products' => array( 'title' => '제품', 'url' => home_url( '/products/' ) ),
				'support'  => array( 'title' => '고객 지원', 'url' => home_url( '/#support' ) ),
				'about'    => array( 'title' => '회사 소개', 'url' => home_url( '/#about' ) ),
			)
		);

		$locations            = get_theme_mod( 'nav_menu_locations', array() );
		$locations['primary'] = $primary_id;
		$locations['footer']  = $footer_id;
		set_theme_mod( 'nav_menu_locations', $locations );
	}

	/**
	 * Creates or updates a named menu and its seed-owned items.
	 *
	 * @param string                           $name Menu name.
	 * @param array<string,array<string,mixed>> $items Menu item definitions keyed by stable seed ID.
	 */
	private function upsert_menu( string $name, array $items ): int {
		$menu    = wp_get_nav_menu_object( $name );
		$menu_id = $menu ? (int) $menu->term_id : wp_create_nav_menu( $name );

		if ( is_wp_error( $menu_id ) ) {
			WP_CLI::error( $menu_id->get_error_message() );
		}

		$existing_items = wp_get_nav_menu_items( $menu_id, array( 'post_status' => 'any' ) );
		$seeded_items   = array();
		foreach ( $existing_items ? $existing_items : array() as $existing_item ) {
			$key = (string) get_post_meta( $existing_item->ID, '_kerex_seed_menu_key', true );
			if ( '' !== $key ) {
				$seeded_items[ $key ] = (int) $existing_item->ID;
			}
		}

		foreach ( $items as $position => $item ) {
			$item_id = wp_update_nav_menu_item(
				$menu_id,
				$seeded_items[ $position ] ?? 0,
				array(
					'menu-item-title'     => $item['title'],
					'menu-item-object-id' => $item['object_id'] ?? 0,
					'menu-item-object'    => $item['object'] ?? 'custom',
					'menu-item-type'      => $item['type'] ?? 'custom',
					'menu-item-url'       => $item['url'] ?? '',
					'menu-item-position'  => array_search( $position, array_keys( $items ), true ) + 1,
					'menu-item-status'    => 'publish',
				)
			);

			if ( is_wp_error( $item_id ) ) {
				WP_CLI::error( $item_id->get_error_message() );
			}

			update_post_meta( $item_id, '_kerex_seed_menu_key', $position );
		}

		return (int) $menu_id;
	}
}

WP_CLI::add_command( 'kerex seed', 'Kerex_Seed_Command' );
