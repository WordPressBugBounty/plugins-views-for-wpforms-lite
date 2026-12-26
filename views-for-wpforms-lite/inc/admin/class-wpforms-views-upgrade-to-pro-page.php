<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class WPForms_Views_Upgrade_to_Pro_Page {

	/**
	 * Version of the page's CSS and JS, change it when they are edited.
	 */
	const ASSETS_VERSION = '3.5';

	private $hook = '';

	function __construct() {
		add_action( 'admin_menu', array( $this, 'add_page' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_assets' ) );
		if ( isset( $_GET['page'] ) && ( $_GET['page'] == 'wpforms-views-get-pro' ) ) {
			add_filter( 'wpforms_admin_header', '__return_false' );
			add_filter( 'wpforms_admin_flyoutmenu', '__return_false' );
		}

	}

	function add_page() {
		$this->hook = add_submenu_page(
			'edit.php?post_type=wpforms-views',
			__( 'Get Pro', 'views-for-wpforms-lite' ),
			'<strong style="color: #FCB214;">' . esc_html__( 'Get Pro', 'views-for-wpforms-lite' ) . '</strong>',
			'manage_options',
			'wpforms-views-get-pro',
			array( $this, 'upgrade_to_pro_page' )
		);
	}

	function enqueue_assets( $hook ) {
		if ( ! $this->hook || $hook !== $this->hook ) {
			return;
		}
		wp_enqueue_style( 'wpf-views-get-pro', WPFORMS_VIEWS_URL_LITE . '/assets/css/get-pro.css', array( 'dashicons' ), self::ASSETS_VERSION );
		wp_enqueue_script( 'wpf-views-get-pro', WPFORMS_VIEWS_URL_LITE . '/assets/js/get-pro.js', array(), self::ASSETS_VERSION, true );
	}

	/**
	 * Add campaign parameters to a link.
	 *
	 * @param string $url     Address.
	 * @param string $content Place of the link on the page, to compare which links are used.
	 * @return string
	 */
	private function link( $url, $content ) {
		return add_query_arg(
			array(
				'utm_source'   => 'wordpress-plugin-dashboard',
				'utm_medium'   => 'wpforms-views-upgrade-page',
				'utm_campaign' => 'wpforms-views-lite-version',
				'utm_content'  => $content,
			),
			$url
		);
	}

	private function pricing_link( $content ) {
		return $this->link( 'https://formviewswp.com/pricing/', $content );
	}

	/**
	 * Plans, from the smallest to the largest. Each one includes the features of the plans before it.
	 */
	private function get_plans() {
		return array(
			1 => __( 'Personal', 'views-for-wpforms-lite' ),
			2 => __( 'Professional', 'views-for-wpforms-lite' ),
			3 => __( 'Developer', 'views-for-wpforms-lite' ),
		);
	}

	private function get_goals() {
		$demo = 'https://demo.formviewswp.com/views-demos/';

		return array(
			'directory'    => array(
				'title' => __( 'Build a searchable directory', 'views-for-wpforms-lite' ),
				'text'  => __( 'Show entries as cards with a search form and filters, and give each one its own profile page. Good for members, staff, businesses and listings.', 'views-for-wpforms-lite' ),
				'alt'   => __( 'Member directory with photos, a search form and filters', 'views-for-wpforms-lite' ),
				'plan'  => 3,
				'demo'  => $demo . 'member-directory/',
			),
			'edit'         => array(
				'title' => __( 'Let people update their own entry', 'views-for-wpforms-lite' ),
				'text'  => __( 'Your form opens filled with their entry, and saving it updates that entry. Logged-in users edit from the View. Everyone else can get a secure link by email, with no account needed.', 'views-for-wpforms-lite' ),
				'alt'   => __( 'Page where a visitor requests an email link to edit their entry', 'views-for-wpforms-lite' ),
				'plan'  => 3,
				'demo'  => 'https://demo.formviewswp.com/try-editing-wpforms-entries/',
			),
			'live-filters' => array(
				'title' => __( 'Let visitors filter entries', 'views-for-wpforms-lite' ),
				'text'  => __( 'Put checkboxes, dropdowns, range sliders and star ratings beside your entries. Results update as visitors change them, without reloading the page.', 'views-for-wpforms-lite' ),
				'alt'   => __( 'Rental listings filtered by property type, rent and bedrooms', 'views-for-wpforms-lite' ),
				'plan'  => 2,
				'demo'  => $demo . 'live-filters/',
			),
			'calendar'     => array(
				'title' => __( 'Show entries on a calendar', 'views-for-wpforms-lite' ),
				'text'  => __( 'Any form with a date field can fill a month, week, day or list calendar. Use it for events, class schedules, bookings or staff leave.', 'views-for-wpforms-lite' ),
				'alt'   => __( 'Monthly calendar with events in different colors', 'views-for-wpforms-lite' ),
				'plan'  => 3,
				'demo'  => $demo . 'event-calendar/',
			),
			'bulk-actions' => array(
				'title' => __( 'Process many entries at once', 'views-for-wpforms-lite' ),
				'text'  => __( 'Your team selects entries on the page and edits, approves or deletes them together, without opening the WordPress admin.', 'views-for-wpforms-lite' ),
				'alt'   => __( 'Table of orders with several rows selected for bulk editing', 'views-for-wpforms-lite' ),
				'plan'  => 3,
				'demo'  => $demo . 'bulk-editing/',
			),
			'datatable'    => array(
				'title' => __( 'Export entries to Excel, CSV or PDF', 'views-for-wpforms-lite' ),
				'text'  => __( 'DataTables sort and search instantly, and add buttons to print, copy or download the entries on the page.', 'views-for-wpforms-lite' ),
				'alt'   => __( 'Student table with copy, CSV, Excel, PDF and print buttons', 'views-for-wpforms-lite' ),
				'plan'  => 3,
				'demo'  => 'https://demo.formviewswp.com/datatable-view/',
			),
		);
	}

	/**
	 * Features of the plan finder: name, smallest plan which includes it, and its documentation.
	 */
	private function get_features() {
		$docs = 'https://formviewswp.com/docs/';

		return array(
			array( __( 'List View with cards in columns', 'views-for-wpforms-lite' ), 1, 'https://demo.formviewswp.com/user-profiles/' ),
			array( __( 'Search form', 'views-for-wpforms-lite' ), 1, $docs . 'how-to-configure-the-search-form/' ),
			array( __( 'Filter and sort by any field', 'views-for-wpforms-lite' ), 1, $docs . 'how-to-filter-wpforms-entries-using-merge-tags/' ),
			array( __( 'Show users only their own entries', 'views-for-wpforms-lite' ), 1, 'https://formviewswp.com/how-to-display-only-user-submitted-entries-in-wpforms/' ),
			array( __( '25+ themes and design settings', 'views-for-wpforms-lite' ), 1, $docs . 'how-to-design-style-your-wpforms-view/' ),
			array( __( 'Live Filters', 'views-for-wpforms-lite' ), 2, $docs . 'how-to-add-live-filters-to-wpforms-views/', true ),
			array( __( 'Approve entries before they show, one by one or in bulk', 'views-for-wpforms-lite' ), 2, 'https://formviewswp.com/how-to-display-only-approved-wpforms-entries-using-views-for-wpforms/' ),
			array( __( 'Totals and averages', 'views-for-wpforms-lite' ), 2, $docs . 'how-to-display-wpforms-field-calculations/' ),
			array( __( 'Google Maps', 'views-for-wpforms-lite' ), 2, $docs . 'how-to-use-google-maps-addon-to-display-maps-in-view/' ),
			array( __( 'Edit entries from your site', 'views-for-wpforms-lite' ), 3, 'https://formviewswp.com/how-to-edit-wpforms-entries-from-site-frontend/' ),
			array( __( 'Magic Links to edit without an account', 'views-for-wpforms-lite' ), 3, $docs . 'wpforms-magic-links-edit-entries-without-login/', true ),
			array( __( 'Inline edit and bulk edit', 'views-for-wpforms-lite' ), 3, $docs . 'how-to-bulk-edit-wpforms-entries-from-frontend/', true ),
			array( __( 'Delete entries from your site', 'views-for-wpforms-lite' ), 3, $docs . 'how-to-allow-users-to-delete-wpforms-entries-from-frontend/' ),
			array( __( 'Calendar View', 'views-for-wpforms-lite' ), 3, $docs . 'how-to-create-calendar-view-of-wpforms-entries/', true ),
			array( __( 'DataTables with Excel, CSV and PDF export', 'views-for-wpforms-lite' ), 3, $docs . 'how-to-create-a-datatable-view-of-wpforms-entries-in-frontend/' ),
			array( __( 'A detail page for each entry', 'views-for-wpforms-lite' ), 3, $docs . 'how-to-display-entry-details-on-single-page/' ),
		);
	}

	function upgrade_to_pro_page() {
		$plans  = $this->get_plans();
		$goals  = $this->get_goals();
		$images = WPFORMS_VIEWS_URL_LITE . '/assets/images/';
		?>
		<div class="wrap wpfv-pro">
			<header class="wpfv-pro-header">
				<img src="<?php echo esc_url( $images . 'logo.png' ); ?>" alt="WP FormViews" width="190" height="38">
				<a class="wpfv-pro-button" href="<?php echo esc_url( $this->pricing_link( 'header' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'See plans and pricing', 'views-for-wpforms-lite' ); ?></a>
			</header>
			<hr class="wp-header-end">

			<h1><?php esc_html_e( 'What should people do with your WPForms entries?', 'views-for-wpforms-lite' ); ?></h1>
			<p class="wpfv-pro-lead"><?php esc_html_e( 'Views for WPForms Lite shows entries in a table. Pro lets people search, edit, approve and export them too. Pick a goal to see how it looks.', 'views-for-wpforms-lite' ); ?></p>

			<div class="wpfv-pro-goals">
				<div class="wpfv-pro-tabs" role="tablist" aria-orientation="vertical" aria-label="<?php esc_attr_e( 'Goals', 'views-for-wpforms-lite' ); ?>">
					<?php foreach ( $goals as $id => $goal ) : ?>
						<button type="button" role="tab" id="wpfv-tab-<?php echo esc_attr( $id ); ?>" aria-controls="wpfv-goal-<?php echo esc_attr( $id ); ?>" aria-selected="<?php echo 'directory' === $id ? 'true' : 'false'; ?>"<?php echo 'directory' === $id ? '' : ' tabindex="-1"'; ?>><?php echo esc_html( $goal['title'] ); ?></button>
					<?php endforeach; ?>
				</div>
				<?php foreach ( $goals as $id => $goal ) : ?>
					<div class="wpfv-pro-goal" role="tabpanel" id="wpfv-goal-<?php echo esc_attr( $id ); ?>" aria-labelledby="wpfv-tab-<?php echo esc_attr( $id ); ?>"<?php echo 'directory' === $id ? '' : ' hidden'; ?>>
						<img src="<?php echo esc_url( $images . 'get-pro/' . $id . '.webp?ver=' . self::ASSETS_VERSION ); ?>" alt="<?php echo esc_attr( $goal['alt'] ); ?>" loading="lazy">
						<div class="wpfv-pro-goal-text">
							<p><?php echo esc_html( $goal['text'] ); ?></p>
							<div class="wpfv-pro-goal-actions">
								<a class="wpfv-pro-button" href="<?php echo esc_url( $this->pricing_link( 'goal-' . $id ) ); ?>" target="_blank" rel="noopener">
									<?php
									/* translators: %s - Plan name. */
									echo esc_html( sprintf( __( 'Get the %s plan', 'views-for-wpforms-lite' ), $plans[ $goal['plan'] ] ) );
									?>
								</a>
								<a class="wpfv-pro-button is-secondary" href="<?php echo esc_url( $this->link( $goal['demo'], 'demo-' . $id ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Try the live demo', 'views-for-wpforms-lite' ); ?></a>
							</div>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<section class="wpfv-pro-finder">
				<h2><?php esc_html_e( 'Find the plan you need', 'views-for-wpforms-lite' ); ?></h2>
				<p><?php esc_html_e( 'Tick the features you want. We will point you to the smallest plan that has them all.', 'views-for-wpforms-lite' ); ?></p>
				<div>
				<table>
					<thead>
						<tr>
							<th scope="col"><?php esc_html_e( 'Feature', 'views-for-wpforms-lite' ); ?></th>
							<?php foreach ( $plans as $level => $plan ) : ?>
								<th scope="col" data-plan="<?php echo esc_attr( $level ); ?>"><?php echo esc_html( $plan ); ?></th>
							<?php endforeach; ?>
						</tr>
					</thead>
					<tbody>
						<?php foreach ( $this->get_features() as $feature ) : ?>
							<tr>
								<th scope="row">
									<label><input type="checkbox" value="<?php echo esc_attr( $feature[1] ); ?>" autocomplete="off"> <?php echo esc_html( $feature[0] ); ?></label>
									<?php if ( ! empty( $feature[3] ) ) : ?>
										<span class="wpfv-pro-new"><?php esc_html_e( 'New', 'views-for-wpforms-lite' ); ?></span>
									<?php endif; ?>
									<?php /* translators: %s - Feature name. */ ?>
									<a href="<?php echo esc_url( $this->link( $feature[2], 'finder' ) ); ?>" target="_blank" rel="noopener" aria-label="<?php echo esc_attr( sprintf( __( 'Learn more about: %s', 'views-for-wpforms-lite' ), $feature[0] ) ); ?>"><?php esc_html_e( 'Learn more', 'views-for-wpforms-lite' ); ?></a>
								</th>
								<?php foreach ( $plans as $level => $plan ) : ?>
									<td data-plan="<?php echo esc_attr( $level ); ?>">
										<?php if ( $level >= $feature[1] ) : ?>
											<span class="dashicons dashicons-yes" aria-hidden="true"></span><span class="screen-reader-text"><?php esc_html_e( 'Included', 'views-for-wpforms-lite' ); ?></span>
										<?php else : ?>
											<span class="screen-reader-text"><?php esc_html_e( 'Not included', 'views-for-wpforms-lite' ); ?></span>
										<?php endif; ?>
									</td>
								<?php endforeach; ?>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
				<div class="wpfv-pro-result">
					<p aria-live="polite"
						<?php /* translators: %s - Plan name. */ ?>
						data-result="<?php esc_attr_e( 'The %s plan has everything you ticked.', 'views-for-wpforms-lite' ); ?>"
						data-empty="<?php esc_attr_e( 'Not sure yet? The Developer plan has every feature above.', 'views-for-wpforms-lite' ); ?>"><?php esc_html_e( 'Not sure yet? The Developer plan has every feature above.', 'views-for-wpforms-lite' ); ?></p>
					<?php foreach ( $plans as $level => $plan ) : ?>
						<a class="wpfv-pro-button" data-plan="<?php echo esc_attr( $level ); ?>" data-name="<?php echo esc_attr( $plan ); ?>" href="<?php echo esc_url( $this->pricing_link( 'finder-' . $level ) ); ?>" target="_blank" rel="noopener"<?php echo 3 === $level ? '' : ' hidden'; ?>>
							<?php
							/* translators: %s - Plan name. */
							echo esc_html( sprintf( __( 'Get the %s plan', 'views-for-wpforms-lite' ), $plan ) );
							?>
						</a>
					<?php endforeach; ?>
				</div>
				</div>
				<p class="wpfv-pro-note">
					<?php
					printf(
						/* translators: %1$s - Charts link, %2$s - Import Entries link. */
						esc_html__( 'Also need %1$s or %2$s? The All Access Pass has both, plus everything in Developer.', 'views-for-wpforms-lite' ),
						'<a href="' . esc_url( $this->link( 'https://formviewswp.com/downloads/charts-for-wpforms/', 'all-access' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'charts', 'views-for-wpforms-lite' ) . '</a>',
						'<a href="' . esc_url( $this->link( 'https://formviewswp.com/downloads/wpforms-import-entries/', 'all-access' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'CSV import', 'views-for-wpforms-lite' ) . '</a>'
					);
					?>
				</p>
			</section>

			<div class="wpfv-pro-more">
				<section>
					<h2><?php esc_html_e( 'Before you upgrade', 'views-for-wpforms-lite' ); ?></h2>
					<details open>
						<summary><?php esc_html_e( 'Will I lose the Views I already made?', 'views-for-wpforms-lite' ); ?></summary>
						<p><?php esc_html_e( 'No. Pro uses the same Views and shortcodes, so they stay on your pages. Lite is turned off automatically when you activate Pro.', 'views-for-wpforms-lite' ); ?></p>
					</details>
					<details>
						<summary><?php esc_html_e( 'What if it does not work on my site?', 'views-for-wpforms-lite' ); ?></summary>
						<p><?php esc_html_e( 'If a listed feature does not work and our support cannot fix it within 7 days, we refund your payment in full.', 'views-for-wpforms-lite' ); ?></p>
					</details>
					<details>
						<summary><?php esc_html_e( 'Can I start small and change plan later?', 'views-for-wpforms-lite' ); ?></summary>
						<p><?php esc_html_e( 'Yes. You can move to a larger plan at any time and pay only the difference.', 'views-for-wpforms-lite' ); ?></p>
					</details>
					<p>
						<a href="<?php echo esc_url( $this->link( 'https://formviewswp.com/contact/', 'question' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Ask us a question', 'views-for-wpforms-lite' ); ?></a>
					</p>
				</section>
				<section>
					<h2><?php esc_html_e( 'From our customers', 'views-for-wpforms-lite' ); ?></h2>
					<blockquote>
						<p>I love this plugin to display WPForms data. Aman has been very quick and nice solving my minor problems with my theme with this plugin.</p>
						<cite>Carlos Mlima</cite>
					</blockquote>
					<blockquote>
						<p>By far the best customer service I have ever gotten from any plugin. They really go above and beyond to make it work the way you need it to.</p>
						<cite>Murry Deanna</cite>
					</blockquote>
				</section>
			</div>
		</div>
		<?php
	}


}
new WPForms_Views_Upgrade_to_Pro_Page();
