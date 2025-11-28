 document.getElementById('formFuncionario').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Validações 
            const nome = document.getElementById('nome').value;
            const cpf = document.getElementById('cpf').value;
            const email = document.getElementById('email').value;
            
            if (nome && cpf && email) {
                alert('Funcionário cadastrado com sucesso!');
                this.reset();
            } else {
                alert('Por favor, preencha todos os campos obrigatórios.');
            }
        });

        // Máscara para CPF
        document.getElementById('cpf').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d)/, '$1.$2');
                value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
            }
            e.target.value = value;
        });

        // Máscara para telefone
        document.getElementById('telefone').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length <= 11) {
                value = value.replace(/(\d{2})(\d)/, '($1) $2');
                value = value.replace(/(\d{5})(\d)/, '$1-$2');
            }
            e.target.value = value;
        });

        // integração com backend

        // Função para cadastrar funcionário
async function cadastrarFuncionario(dados) {
    try {
        const response = await fetch('http://localhost/cdp-gestao/backend/api/funcionarios.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(dados)
        });
        
        const result = await response.json();
        
        if(response.ok) {
            alert('Funcionário cadastrado com sucesso!');
            return true;
        } else {
            alert('Erro: ' + result.message);
            return false;
        }
    } catch(error) {
        console.error('Erro:', error);
        alert('Erro ao conectar com o servidor');
        return false;
    }
}

// Função para carregar funcionários
async function carregarFuncionarios() {
    try {
        const response = await fetch('http://localhost/cdp-gestao/backend/api/funcionarios.php');
        const result = await response.json();
        
        if(response.ok) {
            return result.data;
        } else {
            console.error('Erro:', result.message);
            return [];
        }
    } catch(error) {
        console.error('Erro:', error);
        return [];
    }
}

// Event listener para o formulário
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('formFuncionario');
    
    if(form) {
        form.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(form);
            const dados = {
                nome: formData.get('nome'),
                cpf: formData.get('cpf'),
                data_nascimento: formData.get('dataNascimento'),
                genero: formData.get('genero'),
                email: formData.get('email'),
                telefone: formData.get('telefone'),
                cep: formData.get('cep'),
                logradouro: formData.get('logradouro'),
                numero: formData.get('numero'),
                complemento: formData.get('complemento'),
                bairro: formData.get('bairro'),
                cidade: formData.get('cidade'),
                uf: formData.get('uf'),
                cargo: formData.get('cargo'),
                departamento: formData.get('departamento'),
                data_admissao: formData.get('dataAdmissao'),
                salario: parseFloat(formData.get('salario')),
                tipo_contrato: formData.get('tipoContrato'),
                jornada: formData.get('jornada'),
                observacoes: formData.get('observacoes'),
                setor_id: 1 // Defina conforme sua lógica
            };
            
            const sucesso = await cadastrarFuncionario(dados);
            
            if(sucesso) {
                form.reset();
                // Redirecionar ou atualizar lista
            }
        });
    }
});