<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Acompanhamento no Período de Experiência</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            line-height: 1.6;
            color: #000;
            padding: 20px;
        }
        
        .header {
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid #000;
        }
        
        .header h1 {
            font-size: 18px;
            font-weight: bold;
            margin-bottom: 10px;
        }
        
        .header .company-info {
            font-size: 10px;
            line-height: 1.4;
        }
        
        .section {
            margin-bottom: 20px;
        }
        
        .section-title {
            font-size: 14px;
            font-weight: bold;
            margin-bottom: 10px;
            text-decoration: underline;
        }
        
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-bottom: 15px;
        }
        
        .info-item {
            font-size: 11px;
        }
        
        .info-item strong {
            font-weight: bold;
        }
        
        .text-box {
            background-color: #f0f0f0;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            font-size: 11px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 11px;
        }
        
        table th,
        table td {
            border: 1px solid #000;
            padding: 8px;
            text-align: left;
        }
        
        table th {
            background-color: #e0e0e0;
            font-weight: bold;
            text-align: center;
        }
        
        table td {
            text-align: center;
        }
        
        .table-number {
            width: 50px;
        }
        
        .table-concept {
            width: 100px;
        }
        
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ccc;
            font-size: 10px;
        }
        
        .signature-section {
            margin-top: 40px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 40px;
        }
        
        .signature-box {
            text-align: center;
            border-top: 1px solid #000;
            padding-top: 10px;
            margin-top: 60px;
        }
        
        .signature-box p {
            font-size: 11px;
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <!-- Cabeçalho da Empresa -->
    <div class="header">
        <h1>INMCEB</h1>
        <div class="company-info">
            <strong>Instituto de Medicina do Comportamento Euripedes Barsanulfo</strong><br>
            CNPJ: 01.029.180/0001-05<br>
            Administração: (62) 3311-9064 | Serviço Social: (62) 3311-9023 | Geral: (62) 3311-9000<br>
            R. Allan Kardec, 39 - CP: 121 - Bairro Boa Vista - CEP: 75083-560 - Anápolis-GO<br>
            contato@inmceb.med.br | ouvidoria@inmceb.med.br | ti@inmceb.med.br
        </div>
    </div>

    <!-- Título do Documento -->
    <div class="section">
        <h2 class="section-title" style="text-align: center; font-size: 16px; margin-bottom: 20px;">
            ACOMPANHAMENTO NO PERÍODO DE EXPERIÊNCIA
        </h2>
    </div>

    <!-- Informações do Colaborador -->
    <div class="section">
        <div class="info-grid">
            <div class="info-item">
                <strong>Nome do Colaborador:</strong> {{ $acompanhamento->nome_colaborador }}
            </div>
            <div class="info-item">
                <strong>Setor:</strong> {{ $acompanhamento->setor }}
            </div>
            <div class="info-item">
                <strong>Cargo:</strong> {{ $acompanhamento->cargo }}
            </div>
            <div class="info-item">
                <strong>Data de Admissão:</strong> {{ $acompanhamento->data_admissao->format('d/m/Y') }}
            </div>
            <div class="info-item">
                <strong>Horário de Trabalho:</strong> {{ $acompanhamento->horario_trabalho }}
            </div>
            <div class="info-item">
                <strong>Chefia Imediata:</strong> {{ $acompanhamento->chefia_imediata ?? 'Não informado' }}
            </div>
            <div class="info-item">
                <strong>Data de Término da Experiência:</strong> {{ $acompanhamento->data_termino_experiencia->format('d/m/Y') }}
            </div>
            <div class="info-item">
                <strong>Data de Devolução ao RH:</strong> {{ $acompanhamento->data_devolucao_rh ? $acompanhamento->data_devolucao_rh->format('d/m/Y') : 'Não informado' }}
            </div>
        </div>
    </div>

    <!-- Texto Explicativo -->
    <div class="text-box">
        <p style="margin-bottom: 10px;">
            Comunico que o período de experiência do colaborador acima identificado termina em 
            <strong>{{ $acompanhamento->data_termino_experiencia->format('d/m/Y') }}</strong>, 
            devendo o gestor imediato avaliar seu desempenho conforme os fatores abaixo, devolvendo em seguida ao Recursos Humanos até o dia 
            <strong>{{ $acompanhamento->data_devolucao_rh ? $acompanhamento->data_devolucao_rh->format('d/m/Y') : '____/____/____' }}</strong> 
            (prazo de 2 dias úteis) a fim de que possamos adotar as providências que se fizerem necessárias.
        </p>
        <p>
            Os itens a seguir relacionados abrangem os principais fatores de avaliação para todos os cargos existentes no INMCEB, devendo o gestor imediato avaliar somente aqueles que traduzem o desempenho do colaborador no exercício de suas funções.
        </p>
    </div>

    <!-- Conceitos -->
    <div class="section">
        <p style="font-weight: bold; margin-bottom: 10px;">CONCEITOS:</p>
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; font-size: 11px; margin-bottom: 15px;">
            <div><strong>O</strong> - Ótimo</div>
            <div><strong>B</strong> - Bom</div>
            <div><strong>R</strong> - Regular</div>
            <div><strong>I</strong> - Insuficiente</div>
        </div>
    </div>

    <!-- Tabela de Avaliação -->
    <div class="section">
        <table>
            <thead>
                <tr>
                    <th class="table-number">N°</th>
                    <th>FATORES DE AVALIAÇÃO</th>
                    <th class="table-concept">CONCEITO</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $fatores = [
                        'assiduidade' => 'Assiduidade',
                        'pontualidade' => 'Pontualidade',
                        'produtividade' => 'Produtividade',
                        'conhecimento_trabalho' => 'Conhecimento do Trabalho',
                        'adaptacao_trabalho' => 'Adaptação ao Trabalho',
                        'adaptacao_normas' => 'Adaptação às Normas do INMCEB',
                        'interesse' => 'Interesse',
                        'iniciativa' => 'Iniciativa',
                        'relacionamento_gestor' => 'Relacionamento com o Gestor',
                        'organizacao' => 'Organização',
                        'senso_responsabilidade' => 'Senso de Responsabilidade',
                        'planejamento_trabalho' => 'Planejamento do Trabalho',
                        'lideranca' => 'Liderança',
                    ];
                @endphp
                @foreach($fatores as $key => $label)
                <tr>
                    <td style="text-align: center;">{{ $loop->iteration }}</td>
                    <td>{{ $label }}</td>
                    <td style="font-weight: bold; font-size: 14px;">{{ $acompanhamento->$key ?? '-' }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <!-- Parecer do Supervisor -->
    <div class="section">
        <div style="background-color: #f0f0f0; padding: 15px; border: 1px solid #ccc;">
            <h3 style="font-weight: bold; margin-bottom: 15px; font-size: 13px;">PARECER DO SUPERVISOR:</h3>
            
            <div style="margin-bottom: 15px;">
                @if($acompanhamento->prorrogacao_experiencia)
                    <p style="margin-bottom: 8px;">
                        <strong>Prorrogação da experiência no mesmo cargo:</strong> 
                        {{ $acompanhamento->prorrogacao_sim ? 'Sim' : 'Não' }}
                    </p>
                @endif
                
                @if($acompanhamento->admissao_definitiva)
                    <p style="margin-bottom: 8px;">
                        <strong>Admissão Definitiva:</strong> Sim
                    </p>
                @endif
                
                @if($acompanhamento->desligamento)
                    <p style="margin-bottom: 8px;">
                        <strong>Desligamento do colaborador:</strong> Sim
                    </p>
                @endif
            </div>

            @if($acompanhamento->justificativa)
            <div style="margin-top: 15px;">
                <strong>Justificativa:</strong>
                <p style="margin-top: 8px; padding: 10px; background-color: #fff; border: 1px solid #ccc;">
                    {{ $acompanhamento->justificativa }}
                </p>
            </div>
            @endif
        </div>
    </div>

    <!-- Assinaturas -->
    <div class="signature-section">
        <div class="signature-box">
            <p><strong>Gestor Imediato</strong></p>
            <p>{{ $acompanhamento->gestor->name ?? '_________________________' }}</p>
        </div>
        <div class="signature-box">
            <p><strong>Recursos Humanos</strong></p>
            <p>{{ $acompanhamento->solicitante->name ?? '_________________________' }}</p>
        </div>
    </div>

    <!-- Rodapé -->
    <div class="footer">
        <p style="text-align: center; font-size: 10px; color: #666;">
            Documento gerado em {{ now()->format('d/m/Y H:i:s') }}
        </p>
    </div>
</body>
</html>

