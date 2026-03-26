<?php
namespace Modules\Forum\Controllers;

use Ilch\Controller\Frontend;
use Modules\Forum\Mappers\Topic as TopicMapper;

class Search extends Frontend
{
    public function indexAction()
    {
        $this->getLayout()->getHmenu()
            ->add($this->getTranslator()->trans('forum'), ['controller' => 'index', 'action' => 'index'])
            ->add($this->getTranslator()->trans('search'), ['controller' => 'search', 'action' => 'index']);

        $query   = trim($this->getRequest()->getParam('q') ?? '');
        $results = [];

        if (strlen($query) >= 3) {
            $topicMapper = new TopicMapper();
            $results     = $topicMapper->searchTopics($query, 50);
        }

        $this->getView()->set('query',   $query);
        $this->getView()->set('results', $results);
    }
}
