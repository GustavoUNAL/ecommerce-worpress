<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
nb_render( nb_view() !== '' ? nb_view() : 'home' );
