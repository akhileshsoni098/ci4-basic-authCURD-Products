<?php

namespace App\Filters;

use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Config\Services;

class BasicAuthFilter implements FilterInterface
{
    /**
     * Do whatever processing this filter needs to do.
     * By default it should not return anything during
     * normal execution. However, when an abnormal state
     * is found, it should return an instance of
     * CodeIgniter\HTTP\Response. If it does, script
     * execution will end and that Response will be
     * sent back to the client, allowing for error pages,
     * redirects, etc.
     *
     * @param RequestInterface $request
     * @param array|null       $arguments
     *
     * @return RequestInterface|ResponseInterface|string|void
     */
    public function before(RequestInterface $request, $arguments = null)
    {
        $Authorization = $request->getServer("HTTP_AUTHORIZATION");

        if (!$Authorization) {

            return Services::response()->setStatusCode(400)->setJSON([
                "status" => false,
                "message" => "UnAuthorized access"
            ]);
        }

        // verify Authorization header pattern [Basic username:password]


        $AuthorizationStringPart = explode(" ", $Authorization);

        if (count($AuthorizationStringPart) !== 2 || $AuthorizationStringPart[0] !== "Basic") {
            return Services::response()->setStatusCode(400)->setJSON([
                "status" => false,
                "message" => "UnAuthorized access.."
            ]);
        }


        // verify the username or password


        // decode base64
        $decoded = base64_decode($AuthorizationStringPart[1]);

        list($username, $password) = explode(":", $decoded);

        // actual credentials
        $validUsername = "CI_APIS_ADMIN";
        $validPassword = "admin#123";

        // check
        if ($username !== $validUsername || $password !== $validPassword) {
            return Services::response()->setStatusCode(401)->setJSON([
                "status" => false,
                "message" => "Unauthorized Access"
            ]);
        }
    }
    /**
     * Allows After filters to inspect and modify the response
     * object as needed. This method does not allow any way
     * to stop execution of other after filters, short of
     * throwing an Exception or Error.
     *
     * @param RequestInterface  $request
     * @param ResponseInterface $response
     * @param array|null        $arguments
     *
     * @return ResponseInterface|void
     */
    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
        //
    }
}
