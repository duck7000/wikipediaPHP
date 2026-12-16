<?php

declare(strict_types=1);

#############################################################################
# wikipediaPHP                                  ed (github user: duck7000)  #
# written by ed (github user: duck7000)                                     #
# ------------------------------------------------------------------------- #
# This program is free software; you can redistribute and/or modify it      #
# under the terms of the GNU General Public License (see doc/LICENSE)       #
#############################################################################

namespace Wiki;

/**
 * Search wikipedia api
 * @author ed (github user: duck7000)
 */
class Search extends MdbBase
{

    protected $results = array();

    /**
     * @param Config $config OPTIONAL override default config
     */
    public function __construct(?Config $config = null)
    {
        parent::__construct($config);
    }

    /**
     * Search for wikipedia pages matching input search query
     * @param string $earchString input search query
     * @param array
     */
    public function search(string $searchString, string $siteLanguage = 'en'): array
    {
        $searchResults = $this->api->searchWikipedia($searchString, $siteLanguage);
        if (!empty($searchResults)) {
            if (
                isset($searchResults->query->search)
                && is_array($searchResults->query->search)
                && count($searchResults->query->search) > 0
            ) {
                foreach ($searchResults->query->search as $title) {
                    $this->results[] = array(
                        'title' => $title->title ?? null,
                        'pageId' => $title->pageid ?? null,
                        'description' => $title->snippet ?? null
                    );
                }
            }
        }
        return $this->results;
    }

}
