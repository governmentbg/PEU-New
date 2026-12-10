<?php

declare(strict_types=1);

namespace admin\modules\site\galleries;

use schema\GalleriesEntity;
use vakata\http\Request;
use vakata\http\Uri as Url;
use vakata\http\Response as Response;
use webadmin\modules\common\crud\CRUDController;
use webadmin\modules\common\crud\CRUDException;
use webadmin\modules\common\crud\CRUDNotFoundException;

/**
 * @extends CRUDController<GalleriesEntity,GalleriesService>
 */
class GalleriesController extends CRUDController
{
    /**
     * @param Request $request 
     * @return Response 
     */
    public function postPartial(Request $request): Response
    {
        try {
            if (!$this->module->canUpdate()) {
                throw new CRUDNotFoundException('crud.update.notallowed');
            }
            $entity = $this->service->read($request->getUrl()->getSegment(2));
            $this->service->partial($this->service->id($entity), $request->getPost());
        } catch (CRUDException) {
            return (new Response(400));
        }
        return (new Response(200));
    }
}
