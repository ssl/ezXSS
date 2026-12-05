<?php
class ApikeysController extends Controller
{
    /**
     * Web-reachable actions.
     */
    public static $routable = array('index', 'delete');

    /**
     * GET lists, POST creates the current user's API keys.
     */
    public function index()
    {
        $user = $this->begin(array('GET', 'POST'));
        $this->cap('apikey.manage');

        if (isPOST()) {
            return $this->create($user);
        }

        $keys = Token::listForUser($user['id'], 'apikey');
        $this->respond($keys);
    }

    /**
     * DELETE /api/apikeys/delete/{id} - revoke one of the user's keys.
     *
     * @param int $id
     */
    public function delete($id)
    {
        $user = $this->begin('DELETE');
        $this->cap('apikey.manage');

        $id = $this->validId($id, 'key');

        $row = Token::query()
            ->where('id', $id)
            ->where('user_id', (int) $user['id'])
            ->where('type', 'apikey')
            ->first();

        if (!$row) {
            return $this->error('API key not found.', 404);
        }

        Token::revokeById($id, (int) $user['id']);
        $this->respond(array('revoked' => true, 'id' => $id));
    }

    /**
     * Create a named API key and return the raw token once.
     *
     * @param array $user
     */
    private function create($user)
    {
        $body = $this->input();
        $name = isset($body['name']) ? trim((string) $body['name']) : '';
        if ($name === '' || strlen($name) > 100) {
            return $this->error('A key name (1-100 chars) is required.', 422);
        }

        $ttl = null;
        if (isset($body['ttl']) && is_numeric($body['ttl']) && (int) $body['ttl'] > 0) {
            $ttl = (int) $body['ttl'];
        }

        $issued = Token::issue($user['id'], 'apikey', $name, $ttl);

        $this->respond(array(
            'id'         => $issued['id'],
            'name'       => $name,
            'token'      => $issued['raw'],
            'token_type' => 'Bearer',
            'expires_at' => $issued['expires_at'],
        ), array(), 201);
    }
}
