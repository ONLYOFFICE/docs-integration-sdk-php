<?php

namespace Onlyoffice\DocsIntegrationSdk\Service\Request;

/**
 *
 * (c) Copyright Ascensio System SIA 2026
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *     http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 *
 */


/**
 * Interface HttpClient.
 *
 * @package Onlyoffice\DocsIntegrationSdk\Service\Request
 */

interface HttpClientInterface
{
    /**
     * Send a request; RequestService calls it as request($url, $method, $options)
     *
     * @param string $url - request address
     * @param string $method - request method
     * @param array $options - request options, e.g. "verify", "timeout", "headers", "body"
     *
     * @return void
     */
    public function request($url, $method, $options);
    public function getStatusCode();
    public function getBody();
}
