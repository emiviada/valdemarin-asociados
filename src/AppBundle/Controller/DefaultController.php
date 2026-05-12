<?php

namespace AppBundle\Controller;

use Sensio\Bundle\FrameworkExtraBundle\Configuration\Route;
use Symfony\Bundle\FrameworkBundle\Controller\Controller;
use Symfony\Component\HttpFoundation\Request;
use AppBundle\Entity\Building;
use AppBundle\Form\Type\BuildingSearcherType;
use AppBundle\Form\Type\AuctionSearcherType;
use AppBundle\Form\Type\ContactType;
use AppBundle\Form\Type\MakeRequestType;
use AppBundle\Form\Type\GetInfoType;
use AppBundle\Form\Type\OfferPropertyType;

class DefaultController extends Controller
{
    const CONTACT_EMAIL = 'inmobiliariavaldemarin@gmail.com';

    /**
     * @Route("/", name="homepage")
     */
    public function indexAction()
    {
        // Get featured properties
        $featured = $this->getDoctrine()->getRepository(Building::class)->getFeatured();

		// Searcher forms
		$buildingSearcherForm = $this->createForm(new BuildingSearcherType());
		$auctionSearcherForm = $this->createForm(new AuctionSearcherType());

        return $this->render('default/index.html.twig', array(
        	'featured' => $featured,
        	'buildingSearcherForm' => $buildingSearcherForm->createView(),
        	'auctionSearcherForm' => $auctionSearcherForm->createView()
    	));
    }

    /**
	 * @Route("/inmuebles", name="listing_building")
     */
    public function listingBuildingAction()
    {
    	$em = $this->getDoctrine()->getManager();
    	$results = $em->getRepository('AppBundle:Building')->findAll();

		$viewDetailRoute = 'view_building';
		// Sidebar form
		$formRoute = $this->get('router')->generate('building_search');
		$form = $this->createForm(new BuildingSearcherType());

    	return $this->render('search/listing.html.twig', array(
    		'type' => 'Inmuebles',
    		'results' => $results,
    		'view_detail_route' => $viewDetailRoute,
    		'form_route' => $formRoute,
    		'form' => $form->createView()
		));
    }

    /**
	 * @Route("/subastas", name="listing_auction")
     */
    public function listingAuctionAction()
    {
    	$em = $this->getDoctrine()->getManager();
    	$results = $em->getRepository('AppBundle:Auction')->findAll();

		$viewDetailRoute = 'view_auction';
		// Sidebar form
		$formRoute = $this->get('router')->generate('auction_search');
		$form = $this->createForm(new AuctionSearcherType());

    	return $this->render('search/listing.html.twig', array(
    		'type' => 'Subastas',
    		'results' => $results,
    		'view_detail_route' => $viewDetailRoute,
    		'form_route' => $formRoute,
    		'form' => $form->createView()
		));
    }

    /**
	 * @Route("/inmueble/{slug}", name="view_building")
     */
    public function viewBuildingAction($slug)
    {
		$em = $this->getDoctrine()->getManager();
    	$building = $em->getRepository('AppBundle:Building')->findOneBySlug($slug);

	    if (!$building) {
	        throw $this->createNotFoundException(
	            'No building found for reference '.$slug
	        );
	    }

	    // Sidebar form
		$formRoute = $this->get('router')->generate('building_search');
		$form = $this->createForm(new BuildingSearcherType());

	    return $this->render('default/view_building.html.twig', array(
	    	'building' => $building,
	    	'form_route' => $formRoute,
    		'form' => $form->createView()
    	));
    }

    /**
	 * @Route("/subasta/{slug}", name="view_auction")
     */
    public function viewAuctionAction($slug)
    {
		$em = $this->getDoctrine()->getManager();
    	$auction = $em->getRepository('AppBundle:Auction')->findOneBySlug($slug);

	    if (!$auction) {
	        throw $this->createNotFoundException(
	            'No auction found for name '.$slug
	        );
	    }

	    // Sidebar form
		$formRoute = $this->get('router')->generate('auction_search');
		$form = $this->createForm(new AuctionSearcherType());

	    return $this->render('default/view_auction.html.twig', array(
	    	'auction' => $auction,
	    	'form_route' => $formRoute,
    		'form' => $form->createView()
    	));
    }

    /**
     * @Route("/inmuebles/buscar/", name="building_search")
     */
    public function buildingSearchAction(Request $request)
    {
    	$em = $this->getDoctrine()->getManager();
    	$buildingSearcher = $request->request->get('building_searcher');
		$results = $em->getRepository('AppBundle:Building')->search($buildingSearcher);

		$viewDetailRoute = 'view_building';
		// Sidebar form
		$formRoute = $this->get('router')->generate('building_search');
		$form = $this->createForm(new BuildingSearcherType());
		if ($request->isMethod('POST')) {
			$form->handleRequest($request);
		}

    	return $this->render('search/listing.html.twig', array(
    		'type' => 'Inmuebles',
    		'results' => $results,
    		'view_detail_route' => $viewDetailRoute,
    		'form_route' => $formRoute,
    		'form' => $form->createView()
		));
    }

    /**
     * @Route("/subastas/buscar/", name="auction_search")
     */
    public function auctionSearchAction(Request $request)
    {
    	$em = $this->getDoctrine()->getManager();
    	$auctionSearcher = $request->request->get('auction_searcher');
		$results = $em->getRepository('AppBundle:Auction')->search($auctionSearcher);

		$viewDetailRoute = 'view_auction';
		// Sidebar form
		$formRoute = $this->get('router')->generate('auction_search');
		$form = $this->createForm(new AuctionSearcherType());
		if ($request->isMethod('POST')) {
			$form->handleRequest($request);
		}

    	return $this->render('search/listing.html.twig', array(
    		'type' => 'Subastas',
    		'results' => $results,
    		'view_detail_route' => $viewDetailRoute,
    		'form_route' => $formRoute,
    		'form' => $form->createView()
		));
    }

    /**
     * @Route("/contacto", name="contact")
     */
    public function contactAction(Request $request)
    {
    	$form = $this->createForm(new ContactType());

    	if ($request->isMethod('POST')) {
			$form->handleRequest($request);
			$form = $this->processForm($form, 'contact', 'email/contact.html.twig');
		}

		return $this->render('default/contact.html.twig', array(
    		'form' => $form->createView(),
    		'form_action' => 'contact',
    		'title' => 'Cont&aacute;ctenos',
    		'intro' => 'Si desea contactarnos, por favor complete el siguiente formulario y en la brevedad nos
    			pondremos en contacto con usted.'
		));
    }

    /**
     * @Route("/haga-su-pedido", name="make_request")
     */
    public function makeRequestAction(Request $request)
    {
    	$form = $this->createForm(new MakeRequestType());

    	if ($request->isMethod('POST')) {
			$form->handleRequest($request);
			$form = $this->processForm($form, 'make_request', 'email/contact.html.twig');
		}

		return $this->render('default/contact.html.twig', array(
    		'form' => $form->createView(),
    		'form_action' => 'make_request',
    		'title' => 'Haga su Pedido',
    		'intro' => 'Si no encontro lo que buscaba en nuestro sitio, por favor dejenos su inquietud.'
		));
    }

    /**
     * @Route("/quiero-recibir-informacion", name="get_info")
     */
    public function getInfoAction(Request $request)
    {
    	$form = $this->createForm(new GetInfoType());

    	if ($request->isMethod('POST')) {
			$form->handleRequest($request);
			$form = $this->processForm($form, 'get_info', 'email/get_info.html.twig');
		}

		return $this->render('default/get_info.html.twig', array(
    		'form' => $form->createView()
		));
    }

    /**
     * @Route("/ofrezca-su-propiedad", name="offer_property")
     */
    public function offerPropertyAction(Request $request)
    {
    	$form = $this->createForm(new OfferPropertyType());

    	if ($request->isMethod('POST')) {
			$form->handleRequest($request);
			$form = $this->processForm($form, 'offer_property', 'email/contact.html.twig');
		}

		return $this->render('default/contact.html.twig', array(
    		'form' => $form->createView(),
    		'form_action' => 'offer_property',
    		'title' => 'Ofrezca su Propiedad',
    		'intro' => 'Si usted desea vender o alquilar su propiedad complete el siguiente formulario y en la brevedad nos pondremos en contacto con usted.'
		));
    }

    /**
	 * processForm() function
	 * @param object $form
	 * @param string $type
	 * @param string $template
	 */
	protected function processForm($form, $type, $template)
	{
		if ($form->isValid()) {
			switch ($type) {
				case 'make_request':
					$subject = 'Haga su Pedido | valdemarinasociados.com.ar';
					$newForm = new MakeRequestType();
					$messageLabel = 'Inquietud';
					break;
				case 'get_info':
					$subject = 'Quiero Recibir Informacion | valdemarinasociados.com.ar';
					$newForm = new GetInfoType();
					$messageLabel = '';
					break;
				case 'offer_property':
					$subject = 'Ofrezca su Propiedad | valdemarinasociados.com.ar';
					$newForm = new OfferPropertyType();
					$messageLabel = 'Datos de la Propiedad';
					break;
				case 'contact':
				default:
					$subject = 'Formulario de contacto | valdemarinasociados.com.ar';
					$newForm = new ContactType();
					$messageLabel = 'Sugerencias / Comentarios';
					break;
			}

			// Send the email
			$data = $form->getData();
			$message = \Swift_Message::newInstance()
		        ->setSubject($subject)
		        ->setFrom($data['email'])
		        ->setTo(self::CONTACT_EMAIL)
		        ->setBody(
		            $this->renderView(
		                $template,
		                array('data' => $data, 'messageLabel' => $messageLabel)
		            ),
		            'text/html'
		        )
		    ;
		    $sent = $this->get('mailer')->send($message);

			if ($sent) {
				$this->get('request')->getSession()->getFlashBag()->add(
					'success',
					'El formulario se ha enviado exitosamente!'
				);
			}

			$form = $this->createForm($newForm);
		}

		return $form;
	}

    /**
     * @Route("/acerca/estudio-juridico", name="legal_advice")
     */
    public function legalAdviceAction()
    {
    	return $this->render('about/legal_advice.html.twig');
    }

    /**
     * @Route("/acerca/nuestros-servicios", name="our_services")
     */
    public function ourServicesAction()
    {
    	return $this->render('about/our_services.html.twig');
    }

    /**
     * @Route("/acerca/quienes-somos", name="who_we_are")
     */
    public function whoWeAreAction()
    {
    	return $this->render('about/who_we_are.html.twig');
    }
}
