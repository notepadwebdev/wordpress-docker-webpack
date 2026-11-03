<?php


// Keep all TinyMCE editing canvases legible regardless of front-end theme colours.
add_filter( 'tiny_mce_before_init', 'theme_mce_editor_colours' );
add_filter( 'teeny_mce_before_init', 'theme_mce_editor_colours' );
function theme_mce_editor_colours( $init_array ) {
  $editor_colour_styles = 'html, body { background-color: #fff !important; color: #000 !important; } body * { color: #000 !important; }';

  if ( ! empty( $init_array['content_style'] ) ) {
    $init_array['content_style'] = rtrim( $init_array['content_style'] ) . ' ' . $editor_colour_styles;
  } else {
    $init_array['content_style'] = $editor_colour_styles;
  }

  return $init_array;
}


// Editor Formats.
add_filter( 'tiny_mce_before_init', 'my_mce_before_init_insert_formats' );
function my_mce_before_init_insert_formats($init_array) {

  $style_formats = array(
    array(
      'title' => 'Typography',
      'items' => array(
        array(
          'title' => 'Title',
          'items' => array(
            array(
              'title' => '3xl',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-title f-3xl')
            ),
            array(
              'title' => '2xl',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-title f-2xl')
            ),
            array(
              'title' => 'xl',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-title f-xl')
            ),
            array(
              'title' => 'lg',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-title f-lg')
            ),
            array(
              'title' => 'md',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-title f-md')
            ),
            array(
              'title' => 'sm',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-title f-sm')
            ),
            array(
              'title' => 'xs',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-title f-xs')
            ),
            array(
              'title' => '2xs',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-title f-2xs')
            ),
          ),
        ),
        array(
          'title' => 'Body',
          'items' => array(
            array(
              'title' => '2xl',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-body f-2xl')
            ),
            array(
              'title' => 'xl',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-body f-xl')
            ),
            array(
              'title' => 'lg',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-body f-lg')
            ),
            array(
              'title' => 'md',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-body f-md')
            ),
            array(
              'title' => 'sm',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-body f-sm')
            ),
            array(
              'title' => 'xs',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-body f-xs')
            ),
            array(
              'title' => '2xs',
              'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
              'classes' => array('f-body f-2xs')
            ),
          ),
        ),
        array(
          'title' => 'Caps Text',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('f-caps')
        ),
        array(
          'title' => 'Tick List',
          'selector' => 'ul',
          'classes' => array('tick-list')
        ),
      )
    ),
    array(
      'title' => 'Container',
      'items' => array(
        array(
          'title' => '11 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-11')
        ),
        array(
          'title' => '10 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-10')
        ),
        array(
          'title' => '9 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-9')
        ),
        array(
          'title' => '8 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-8')
        ),
        array(
          'title' => '7 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-7')
        ),
        array(
          'title' => '6 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-6')
        ),
        array(
          'title' => '5 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-5')
        ),
        array(
          'title' => '4 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-4')
        ),
        array(
          'title' => '3 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-3')
        ),
        array(
          'title' => '2 cols',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-2')
        ),
        array(
          'title' => '10em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-10em')
        ),
        array(
          'title' => '15em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-15em')
        ),
        array(
          'title' => '20em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-20em')
        ),
        array(
          'title' => '25em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-25em')
        ),
        array(
          'title' => '30em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-30em')
        ),
        array(
          'title' => '35em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-35em')
        ),
        array(
          'title' => '40em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-40em')
        ),
        array(
          'title' => '45em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-45em')
        ),
        array(
          'title' => '50em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-50em')
        ),
        array(
          'title' => '55em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-55em')
        ),
        array(
          'title' => '60em',
          'selector' => 'h1,h2,h3,h4,h5,h6,p,div',
          'classes' => array('l-max-width-60em')
        ),
      )
    ),
  );
  $init_array['style_formats'] = json_encode($style_formats);
  return $init_array;
}

// Display formats button.
add_filter( 'mce_buttons_2', 'my_mce_buttons_2' );
function my_mce_buttons_2($buttons) {
  array_unshift( $buttons, 'styleselect' );
  return $buttons;
}


// Custom WYSIWYG toolbars.
add_filter( 'acf/fields/wysiwyg/toolbars' , 'my_toolbars'  );
function my_toolbars( $toolbars )
{
	// Uncomment to view format of $toolbars
	//
	// echo '< pre >';
	// 	print_r($toolbars);
	// echo '< /pre >';
	// die;
	//

	// Add a new toolbar called "Headings"
	$toolbars['Headings' ] = array();
	$toolbars['Headings' ][1] = array('formatselect', 'alignleft', 'aligncenter', 'alignright', 'wp_adv');
  $toolbars['Headings' ][2] = array('styleselect');

  // Add a new toolbar called "Style Formats Only"
	$toolbars['Style Formats Only' ] = array();
	$toolbars['Style Formats Only' ][1] = array('wp_adv');
  $toolbars['Style Formats Only' ][2] = array('styleselect');

	// Edit the "Full" toolbar and remove 'code'
	// - delet from array code from http://stackoverflow.com/questions/7225070/php-array-delete-by-value-not-key
	if( ($key = array_search('code' , $toolbars['Full' ][2])) !== false )
	{
	  unset( $toolbars['Full' ][2][$key]);
	}

  // Add a new toolbar called "Full No Alignment"
  $toolbars['Full No Alignment' ] = $toolbars['Full' ];
  $alignment_buttons = array('alignleft', 'aligncenter', 'alignright');
  foreach( $toolbars['Full No Alignment' ] as &$toolbar_row )
  {
    $toolbar_row = array_values(array_diff($toolbar_row, $alignment_buttons));
  }
  unset($toolbar_row);


  // Add a new toolbar called "Headings No Alignment"
  $toolbars['Headings No Alignment' ] = $toolbars['Headings' ];
  $alignment_buttons = array('alignleft', 'aligncenter', 'alignright');
  foreach( $toolbars['Headings No Alignment' ] as &$toolbar_row )
  {
    $toolbar_row = array_values(array_diff($toolbar_row, $alignment_buttons));
  }
  unset($toolbar_row);

	// remove the 'Basic' toolbar completely
	// unset( $toolbars['Basic' ] );

	// return $toolbars - IMPORTANT!
	return $toolbars;
}

?>
