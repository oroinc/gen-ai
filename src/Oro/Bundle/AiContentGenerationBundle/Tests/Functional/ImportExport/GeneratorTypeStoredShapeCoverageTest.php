<?php

declare(strict_types=1);

namespace Oro\Bundle\AiContentGenerationBundle\Tests\Functional\ImportExport;

use Oro\Bundle\AiContentGenerationBundle\Entity\OpenAiTransportSettings;
use Oro\Bundle\AiContentGenerationBundle\Integration\OpenAiChannel;
use Oro\Bundle\ConfigBundle\Tests\Functional\ImportExport\AbstractStoredShapeCoverageTestCase;
use Oro\Bundle\IntegrationBundle\Entity\Channel;
use Oro\Bundle\OrganizationBundle\Entity\Organization;

/**
 * The field stores the identifier of an integration channel, and only a channel of an AI type is one it
 * offers, so the measurement that walks every field cannot state a value for it.
 *
 * The toggle of the feature is stated first: the export gives only the fields that the back office shows,
 * and the back office shows the field only when the feature is enabled.
 *
 * @dbIsolationPerTest
 */
class GeneratorTypeStoredShapeCoverageTest extends AbstractStoredShapeCoverageTestCase
{
    #[\Override]
    protected function storedShapes(): array
    {
        return [
            'oro_ai_content_generation.enable_ai_content_generation' => true,
            'oro_ai_content_generation.generator_type' => $this->createChannel()->getId(),
        ];
    }

    private function createChannel(): Channel
    {
        $transport = new OpenAiTransportSettings();
        $transport->setToken('qa-stored-shape-token');

        $channel = new Channel();
        $channel->setType(OpenAiChannel::TYPE);
        $channel->setName('QA stored shape OpenAI');
        $channel->setEnabled(true);
        $channel->setTransport($transport);
        $channel->setOrganization($this->firstOrganization());

        $manager = self::getContainer()->get('doctrine')->getManagerForClass(Channel::class);
        $manager->persist($transport);
        $manager->persist($channel);
        $manager->flush();

        return $channel;
    }

    private function firstOrganization(): Organization
    {
        $organization = self::getContainer()->get('doctrine')
            ->getRepository(Organization::class)
            ->findOneBy([]);

        self::assertNotNull($organization, 'No organization to own the channel.');

        return $organization;
    }
}
