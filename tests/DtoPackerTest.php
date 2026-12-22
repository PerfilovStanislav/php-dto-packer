<?php

namespace Tests;

use DtoPacker\AbstractDto;
use DtoPacker\Validators\AbstractValidator;
use DtoPacker\Validators\FieldValidators;
use DtoPacker\Validators\String\Sha256;
use DtoPacker\Validators\ValidationExceptions;
use PHPUnit\Framework\TestCase;
use Tests\Dto\BackedEnum;
use Tests\Dto\FailDto;
use Tests\Dto\SuccessDto;
use Tests\Dto\UnitEnum;

class DtoPackerTest extends TestCase
{
    public function testSuccessPacking(): void
    {
        $data = [
            'fake'  => null,
            'null'  => null,
            'string'  => 's',
            'strings' => ['ss', 'aa'],
            'strings2' => [['ss', 'aa']],
            'int' => 5,
            'ints' => [5],
            'ints2' => [[5]],
            'float' => 5.5,
            'floats' => [5.5],
            'floats2' => [[5.5]],
            'bool' => true,
            'bools' => [false],
            'bools2' => [[true]],
            'object' => new \stdClass(),
            'objects' => [new \stdClass()],
            'objects2' => [[new \stdClass()]],
            'backedEnum' => BackedEnum::BE,
            'backedEnums' => [BackedEnum::BE],
            'backedEnums2' => [[BackedEnum::BE]],
            'unitEnum' => UnitEnum::UE,
            'unitEnums' => [UnitEnum::UE],
            'unitEnums2' => [[UnitEnum::UE]],
            'datetime' => new \DateTime(),
            'datetimes' => [new \DateTime()],
            'datetimes2' => [[new \DateTime()]],
            'dto' => [
                'object' => [],
                'objects' => [[]],
                'objects2' => [[[]]],
                'backedEnum' => 'be',
                'backedEnums' => ['be'],
                'backedEnums2' => [['be']],
                'unitEnum' => 'UE',
                'unitEnums' => ['UE'],
                'unitEnums2' => [['UE']],
                'datetime' => '2020-01-01',
                'datetimes' => ['2020-01-01'],
                'datetimes2' => [['2025-01-23T14:28:02Z']],
                'dto' => [],
                'dtos' => [[]],
                'dtos2' => [[[]]],
            ],
            'dtos' => [new SuccessDto([])],
            'dtos2' => [[new SuccessDto([])]],
            'abstract_dto' => new SuccessDto([]),
        ];

        $dto = new SuccessDto($data);
        $dto->pack();
        $dto->initialized();
        $dto->has('fake');
        \json_encode($dto);
        \unserialize(\serialize($dto));
        $dto->dto->string = 's';
        $this->assertTrue(isset($dto->string));
        $this->assertTrue(isset($dto['string']));
        $this->assertIsString($dto['string']);
        $dto['string'] = 's';
        unset($dto->string);
        unset($dto['string']);

        $this->assertInstanceOf(SuccessDto::class, $dto);
        $str = "$dto";

        $x = (new class() extends AbstractValidator {});
        $x->setData($dto, 'string');
        foreach ($x('xxx') as $v) {

        }
    }

    public function testFails(): void
    {
        $data = [
            'string'  => 'xxx',
            'strings'  => ['aaaaaaa', 'aaaaaaa'],
            'dto' => [
                'string' => '4242-4242-4242-4242',
                'strings' => [null],
                'be' => UnitEnum::UE,
            ],
            'dto2' => [
                'string' => '',
            ],
            'dtos' => [
                [
                    'string' => null,
                ],
            ],
            'dtos2' => [[['be' => UnitEnum::UE]]],
            'x1' => [1, 2, 3],
            'x2' => [10, 20],
            'x3' => -1,
            'abstract_dto' => [FailDto::class, []],
            'abstract_dtos' => [[FailDto::class, []], new SuccessDto([])],
            'abstract_dtos2' => [[[FailDto::class, []], new SuccessDto([])]],
        ];

        try {
            $dto = new FailDto($data);
        } catch (ValidationExceptions $e) {
            $this->assertIsArray($e->toArray());
            $x = $e->getExceptions();
            $x = "$e";
        }
    }

    public function testUnknownType(): void
    {
        try {
            new Fail2Dto([]);
        } catch (\Throwable $e) {
            $this->assertStringEndsWith('no handler', $e->getMessage());
        }
    }

    public function testUnknownUnionTypes(): void
    {
        try {
            new Fail3Dto([]);
        } catch (\Throwable $e) {
            $this->assertStringEndsWith('RuntimeException', $e->getMessage());
        }
    }

    public function testSha256Validator(): void
    {
        $validLower = \hash('sha256', 'dto-packer');
        $validUpper = \strtoupper($validLower);
        $validMixed = \substr($validLower, 0, 32) . \substr($validUpper, 32);

        $dto = new Sha256Dto(['hash' => $validLower]);
        $this->assertSame($validLower, $dto->hash);

        $dto = new Sha256Dto(['hash' => null]);
        $this->assertNull($dto->hash);

        $invalidValues = [
            '',
            'invalid',
            $validUpper,
            $validMixed,
            \substr($validLower, 0, 63),
            $validLower . 'a',
            \str_repeat('g', 64),
            $validLower . "\n",
        ];

        foreach ($invalidValues as $invalid) {
            try {
                new Sha256Dto(['hash' => $invalid]);
                $this->fail('Expected ValidationExceptions for invalid SHA-256 value');
            } catch (ValidationExceptions $e) {
                $errors = $e->toArray();
                $this->assertCount(1, $errors);
                $this->assertSame('hash', $errors[0]['field']);
                $this->assertSame('Hash must be a valid SHA-256 hash', $errors[0]['error']);
            }
        }
    }
}

class Sha256Dto extends AbstractDto
{
    #[FieldValidators(
        new Sha256(),
    )]
    protected ?string $hash;
}

class Fail2Dto extends AbstractDto
{
    protected Fail2Dto&FailDto $dto;
}

class Fail3Dto extends AbstractDto
{
    protected array|\RuntimeException $dto;
}