<?php

namespace App\Services;

use App\Models\LtiDeployment as DeploymentModel;
use App\Models\LtiRegistration as RegistrationModel;
use Packback\Lti1p3\Interfaces\IDatabase;
use Packback\Lti1p3\Interfaces\ILtiDeployment;
use Packback\Lti1p3\Interfaces\ILtiRegistration;
use Packback\Lti1p3\LtiDeployment;
use Packback\Lti1p3\LtiRegistration;

class LtiDatabase implements IDatabase
{
    public function findRegistrationByIssuer(string $iss, ?string $clientId = null): ?ILtiRegistration
    {
        $query = RegistrationModel::where('issuer', $iss);

        if ($clientId) {
            $query->where('client_id', $clientId);
        }

        $row = $query->first();

        if (!$row) {
            return null;
        }

        return LtiRegistration::new()
            ->setIssuer($row->issuer)
            ->setClientId($row->client_id)
            ->setKeySetUrl($row->key_set_url)
            ->setAuthTokenUrl($row->auth_token_url)
            ->setAuthLoginUrl($row->auth_login_url)
            ->setAuthServer($row->auth_server)
            ->setToolPrivateKey($row->tool_private_key);
    }

    public function findDeployment(string $iss, string $deploymentId, ?string $clientId = null): ?ILtiDeployment
    {
        $registration = RegistrationModel::where('issuer', $iss)
            ->when($clientId, fn($q) => $q->where('client_id', $clientId))
            ->first();

        if (!$registration) {
            return null;
        }

        $deployment = DeploymentModel::where('lti_registration_id', $registration->id)
            ->where('deployment_id', $deploymentId)
            ->first();

        if (!$deployment) {
            return null;
        }

        return LtiDeployment::new()->setDeploymentId($deployment->deployment_id);
    }
}
