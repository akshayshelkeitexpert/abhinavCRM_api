<?php
require url_config . 'framework/model/Contact/ContactModel.php';
require url_config . 'framework/model/Quote/QuoteModel.php';

class DashboardController
{
    public function getAnalytics($data)
    {
        $contactModel = new ContactModel();
        $quoteModel = new QuoteModel();
        $contactedCount = $contactModel->getCount();
        $quotesRequestedCount = $quoteModel->getCount();
        $respData = (object) [
            'contactedCount' => $contactedCount,
            'quotesRequestedCount' => $quotesRequestedCount,
        ];
        return getResponseStatusMessages(200, 'Success', $respData);
    }
}
